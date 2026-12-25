"""Merender foto produk fiktif Tempo Sore: baju dibentangkan di lapangan saat matahari sore.

Butuh numpy, scipy, dan Pillow. Jalankan: python tools/foto_produk.py [folder-hasil] [nama ...]
Hasil per warna: <nama>.webp (di lapangan), <nama>-potong.webp (latar transparan), dan
<nama>-dekat.webp (foto dekat). Hasil per jadwal: jadwal-<nama>.webp (padanan beberapa baju).
Foto pembuka beranda: python tools/foto_produk.py public/images hero hero-ponsel
Contoh nama: polo-baseline-hijau, polo-baseline-hijau-dekat, jadwal-lari.
"""
import re
import sys
import zlib
from concurrent.futures import ProcessPoolExecutor
from pathlib import Path

import numpy as np
from PIL import Image, ImageDraw
from scipy.ndimage import distance_transform_edt, gaussian_filter, map_coordinates, zoom

S = 2  # piksel per satuan gambar (kanvas 600 x 720)
W, H = 600 * S, 720 * S

PALETTE = {
    'hijau': ('#255646', '#c9da45'), 'senja': ('#e2602f', '#f3eee2'), 'gading': ('#e9e1cf', '#1f5fac'),
    'hitam': ('#23262b', '#c9da45'), 'biru': ('#27437a', '#ebe4d5'),
}
PRODUCTS = {
    'kaos-lari-lintas': ('tee', ['hijau', 'gading']), 'singlet-putaran': ('singlet', ['senja', 'hitam']),
    'celana-pendek-laju-5-inci': ('shorts', ['hitam', 'biru']), 'polo-baseline': ('polo', ['gading', 'hijau']),
    'rok-rally': ('skirt', ['hijau', 'gading']), 'celana-pendek-servis': ('shorts', ['gading', 'hijau']),
    'kaos-boxy-selepas-main': ('boxy', ['hitam', 'gading']), 'crewneck-jeda': ('crew', ['biru', 'senja']),
    'windbreaker-senja': ('jacket', ['hijau', 'hitam']),
}

TORSO = 'M222 110C196 122 168 132 146 142C150 190 158 240 160 290C162 400 158 520 154 640C200 654 400 654 446 640C442 520 438 400 440 290C442 240 450 190 454 142C432 132 404 122 378 110C356 146 244 146 222 110Z'
SHORT = 'M150 141C112 156 92 184 78 222C62 264 46 308 36 344C66 362 104 374 136 378C146 346 158 318 168 296C166 240 158 188 150 141Z'
LONG = 'M150 141C110 158 92 200 82 260C66 360 50 470 40 590C64 602 92 606 112 604C126 500 146 390 168 300C166 240 158 188 150 141Z'
SINGLET = 'M214 96L250 96C252 170 276 214 300 214C324 214 348 170 350 96L386 96C386 170 398 236 446 268C440 400 444 520 448 640C400 654 200 654 152 640C156 520 160 400 154 268C202 236 214 170 214 96Z'
SHORTS = 'M170 190C250 200 350 200 430 190C448 300 476 420 492 528C440 548 372 556 322 554C318 490 310 430 300 392C290 430 282 490 278 554C228 556 160 548 108 528C124 420 152 300 170 190Z'
SKIRT = 'M190 190C250 200 350 200 410 190C432 300 476 420 512 520C470 546 400 558 300 558C200 558 130 546 88 520C124 420 168 300 190 190Z'
BACK = 'M222 110C244 98 356 98 378 110C356 146 244 146 222 110Z'
NECK = 'M221 110C244 153 356 153 379 110'


def points(path, mirror=False):
    out, pos = [], np.zeros(2)
    for cmd, args in re.findall(r'([MLCHVZ])([^MLCHVZ]*)', path):
        n = [float(v) for v in re.findall(r'-?[\d.]+', args)]
        if cmd == 'H':
            n, cmd = [n[0], pos[1]], 'L'
        if cmd == 'V':
            n, cmd = [pos[0], n[0]], 'L'
        if cmd in 'ML':
            pos = np.array(n)
            out.append(pos)
        if cmd == 'C':
            for i in range(0, len(n), 6):
                a, b, c = (np.array(n[i + k:i + k + 2]) for k in (0, 2, 4))
                for t in np.linspace(0, 1, 25)[1:]:
                    out.append((1 - t) ** 3 * pos + 3 * (1 - t) ** 2 * t * a + 3 * (1 - t) * t * t * b + t ** 3 * c)
                pos = c
    p = np.array(out)
    if mirror:
        p = p * [-1, 1] + [600, 0]
    return p


def raster(draw_fn):
    img = Image.new('L', (W * 2, H * 2))
    draw_fn(ImageDraw.Draw(img), S * 2)
    return np.asarray(img.resize((W, H), Image.BOX), np.float32) / 255


def fill(path, mirror=False):
    return raster(lambda d, k: d.polygon([tuple(p) for p in points(path, mirror) * k], fill=255))


def stroke(path, width, mirror=False, dash=None):
    p = points(path, mirror)
    if dash:
        seg = np.r_[0, np.cumsum(np.hypot(*np.diff(p, axis=0).T))]
        at = lambda s: np.c_[np.interp(s, seg, p[:, 0]), np.interp(s, seg, p[:, 1])]
        lines = [at(np.linspace(s, s + dash[0], 3)) for s in np.arange(0, seg[-1], sum(dash))]
    else:
        lines = [p]

    def draw(d, k):
        for line in lines:
            d.line([tuple(q) for q in line * k], fill=255, width=max(1, round(width * k)), joint='curve')
    return raster(draw)


def linear(color):
    c = np.array([int(color[i:i + 2], 16) for i in (1, 3, 5)]) / 255
    return (c ** 2.2).astype(np.float32)


def noise(rng, sx, sy=None, shape=(H, W)):
    """Derau halus dengan simpangan baku 1; sx dan sy adalah ukuran gumpalan dalam piksel."""
    sy = sy or sx
    small = rng.standard_normal((int(shape[0] / sy * 2) + 8, int(shape[1] / sx * 2) + 8))
    big = zoom(small, (shape[0] / (small.shape[0] - 6), shape[1] / (small.shape[1] - 6)), order=3)[:shape[0], :shape[1]]
    return ((big - big.mean()) / big.std()).astype(np.float32)


def crease(field, line, width, height, sharp):
    """Lipatan sepanjang garis: satu sisi curam, sisi lain landai, menipis di kedua ujung."""
    k = field.shape[1] / 600
    line = np.array(line) * k
    lo = np.maximum(line.min(0) - 4 * width * k, 0).astype(int)
    hi = np.minimum(line.max(0) + 4 * width * k, [field.shape[1], field.shape[0]]).astype(int)
    if (hi <= lo).any():
        return
    y, x = np.mgrid[lo[1]:hi[1], lo[0]:hi[0]].astype(np.float32)
    best, side, along = np.full(x.shape, 1e9, np.float32), np.zeros_like(x), np.zeros_like(x)
    n = len(line) - 1
    for i in range(n):
        a, d = line[i], line[i + 1] - line[i]
        t = np.clip(((x - a[0]) * d[0] + (y - a[1]) * d[1]) / (d @ d + 1e-6), 0, 1)
        dx, dy = x - a[0] - t * d[0], y - a[1] - t * d[1]
        dist = np.hypot(dx, dy)
        near = dist < best
        best[near] = dist[near]
        side[near] = np.sign(d[0] * dy - d[1] * dx)[near]
        along[near] = ((i + t) / n)[near]
    w = width * k * np.where(side > 0, sharp, 1.0) * (0.45 + 0.55 * np.sin(np.pi * along))
    field[lo[1]:hi[1], lo[0]:hi[0]] += height * np.clip(np.sin(np.pi * along), 0, 1) ** 0.7 * np.exp(-(best / (w + 0.1)) ** 2)


def curve(rng, start, angle, length, bend):
    p, a, out = np.array(start, float), np.radians(angle), []
    step, turn = length / 14, np.radians(bend) / 14
    for _ in range(15):
        out.append(p.copy())
        p += step * np.array([np.cos(a), np.sin(a)])
        a += turn + rng.normal(0, 0.05)
    return out


def folds(rng, shape):
    f = np.zeros((H // 2, W // 2), np.float32)
    r = rng.uniform

    def add(x, y, angle, length, width=9, height=5.0, bend=0):
        crease(f, curve(rng, (x + r(-10, 10), y + r(-12, 12)), angle + r(-9, 9), length * r(.75, 1.2), bend + r(-22, 22)), width * r(.7, 1.4), height * r(.6, 1.25), r(.3, .65))

    if shape in ('tee', 'boxy', 'polo', 'crew', 'jacket', 'singlet'):
        for m in (0, 1):
            X = lambda x: 600 - x if m else x
            A = lambda a: 180 - a if m else a
            top = 268 if shape == 'singlet' else 292
            for a, l in ((28, 120), (52, 170), (74, 240)):
                add(X(176), top, A(a), l, 9, 5)
            add(X(190), 420, A(80), 190, 12, 5)
            add(X(228), 470, A(98), 150, 10, 4)
            add(X(180), 600, A(-28), 120, 9, 4)
            if shape != 'singlet':
                add(X(190), 170, A(40), 90, 10, 3)
                add(X(140), 180, A(112), 120 if shape != 'crew' else 200, 9, 5)
                add(X(112), 220, A(108), 120, 8, 5)
                add(X(150), 262, A(158), 80, 8, 5)
                add(X(150), 300, A(170), 70, 7, 4)
            if shape in ('crew', 'jacket'):
                for y in (330, 400, 470, 530):
                    add(X(128 - (y - 330) * .14), y, A(r(130, 175)), 62, 8, 5)
        for _ in range(5):
            add(r(210, 390), r(300, 590), r(40, 140), r(70, 170), 13, 4)
        add(230, 560, 8, 150, 12, 4)
    elif shape == 'shorts':
        for m in (0, 1):
            X = lambda x: 600 - x if m else x
            A = lambda a: 180 - a if m else a
            for a, l in ((168, 110), (146, 130), (118, 140)):
                add(X(296), 388, A(a), l, 9, 5)
            for x in (185, 205, 228, 250, 275):
                add(X(x), 236, A(96), r(40, 110), 6, 4)
            add(X(170), 330, A(98), 190, 12, 5)
            add(X(220), 420, A(94), 130, 11, 4)
            add(X(150), 480, A(20), 90, 9, 4)
    f = zoom(f, 2, order=1)
    warp = noise(rng, 170) * 26, noise(rng, 170) * 26
    y, x = np.mgrid[0:H, 0:W].astype(np.float32)
    rough = map_coordinates(noise(rng, 95, 150), [y + warp[0], x + warp[1]], order=1, mode='reflect')
    soft = np.sqrt(rough ** 2 + .12)
    crisp = {'jacket': 3.0, 'skirt': .5}.get(shape, 2.0)
    f += -soft * crisp + noise(rng, 330) * 3.5
    if shape == 'jacket':
        n = map_coordinates(noise(rng, 34, 46), [y + warp[0], x + warp[1]], order=1, mode='reflect')
        f += -np.sqrt(n ** 2 + .12) * .9
    return gaussian_filter(f, 2.4 if shape == 'jacket' else 3.4) * (.62 if shape == 'jacket' else 1)


class Cloth:
    def __init__(self, rng):
        self.rng = rng
        self.color = np.zeros((H, W, 3), np.float32)
        self.alpha = np.zeros((H, W), np.float32)
        self.height = np.zeros((H, W), np.float32)
        self.gloss = np.zeros((H, W), np.float32)

    def piece(self, mask, color, lift=0, puff=7, thick=7):
        """Selembar kain di atas yang sudah ada, dengan tepi membulat."""
        d = distance_transform_edt(mask > .5)
        top = lift + thick * (1 - np.exp(-d / puff))
        self.height = np.where(mask > .5, np.maximum(top, gaussian_filter(self.height, 5) * .5 + top * .8), self.height)
        self.paint(mask, color)
        self.alpha = np.maximum(self.alpha, mask)

    def paint(self, mask, color, amount=1):
        m = (mask * amount)[..., None]
        self.color = self.color * (1 - m) + (linear(color) if isinstance(color, str) else color) * m

    def groove(self, mask, depth, blur=2.0):
        self.height -= gaussian_filter(mask, blur) * depth * blur * 1.6

    def stitch(self, path, light, mirror=False):
        self.groove(stroke(path, 2, mirror), 1.6)
        thread = stroke(path, 1.3, mirror, (4.2, 2.2))
        self.height += thread * .9
        self.paint(thread, np.full(3, .75 if light else .02, np.float32), .32)

    def rib(self, mask, angle_from=None):
        y, x = np.mgrid[0:H, 0:W]
        phase = np.arctan2(x - 300 * S, y - angle_from * S) * 170 if angle_from is not None else x * 1.15
        self.height += np.sin(phase) * .75 * mask


def build(shape, color, accent, rng):
    c = Cloth(rng)
    light = sum(linear(color)) < .12
    both = lambda path: np.maximum(fill(path), fill(path, True))
    inside = lambda mask, on: mask * on
    if shape in ('tee', 'boxy', 'polo', 'crew', 'singlet'):
        path = BACK if shape != 'singlet' else 'M250 98C270 126 330 126 350 98C348 172 324 216 300 216C276 216 252 172 250 98Z'
        back = fill(path)
        c.piece(back, color, 0, 5, 3)
        c.paint(back, linear(color) * .5, .8)
        label = fill('M285 108H315V126H285Z')
        c.piece(label, '#efece4', 3, 3, 2)
        c.paint(stroke('M291 117H309', 2.4), '#23262b', .8)
    if shape == 'singlet':
        torso = fill(SINGLET)
        c.piece(torso, color)
        c.paint(inside(fill('M120 330H480V372H120Z'), torso), accent)
        c.paint(inside(fill('M120 384H480V392H120Z'), torso), accent)
        for path in ('M249 96C251 171 275 215 300 215C325 215 349 171 351 96',):
            c.piece(inside(stroke(path, 12), np.maximum(torso, back)), color, 5, 4, 4)
            c.stitch('M241 98C243 180 270 224 300 224C330 224 357 180 359 98', light)
        for m in (0, 1):
            c.stitch('M223 98C223 178 212 246 162 279', light, m)
    elif shape in ('shorts', 'skirt'):
        torso = fill(SHORTS if shape == 'shorts' else SKIRT)
        c.piece(torso, color)
        if shape == 'shorts':
            for m in (0, 1):
                side = inside(fill('M150 190H188C176 300 160 420 142 562H90Z', m), torso)
                c.paint(side, accent)
                c.groove(inside(stroke('M188 190C176 300 160 420 142 562', 2, m), torso), 2)
                c.stitch('M112 512C164 532 228 540 279 538', light, m)
                c.stitch('M110 518C164 538 228 546 279 544', light, m)
            c.groove(stroke('M300 232V394', 2), 3)
            band = inside(fill('M150 180H450V230C350 242 250 242 150 230Z'), torso)
            c.piece(band, color, 7, 5, 5)
            y, x = np.mgrid[0:H, 0:W]
            gather = np.sin(x * .33 + noise(rng, 40) * 2.2)
            c.height += gather * 1.5 * gaussian_filter(band, 6)
            c.stitch('M166 210C250 221 350 221 434 210', light)
            for cord in ('M289 214C281 250 272 268 281 306', 'M311 214C321 246 326 264 313 292'):
                c.piece(stroke(cord, 5.5), '#ece8dd', 14, 3, 6)
        else:
            y, x = np.mgrid[0:H, 0:W].astype(np.float32)
            t = np.clip((y / S - 190) / 345, 0, 1.1)
            u = (x / S - 300) / (110 + 104 * t) * 5.5 + noise(rng, 420) * .05 * (1 + t)
            s = u - np.floor(u)
            pleat = np.where(s < .84, s / .84, (1 - s) / .16)
            c.height += gaussian_filter(pleat, 1.2) * (5 + 13 * t) * (torso > .5)
            c.paint(inside(gaussian_filter((s > .9).astype(np.float32), 1.5), torso), linear(color) * .5, .3)
            c.stitch('M92 506C134 530 200 542 300 542C400 542 466 530 508 506', light)
            band = inside(fill('M170 180H430V234C350 244 250 244 170 234Z'), torso)
            c.piece(band, accent, 20, 5, 6)
            c.stitch('M183 226C250 236 350 236 417 226', False)
    else:
        sleeve = LONG if shape in ('crew', 'jacket') else SHORT
        c.piece(both(sleeve), color, 0, 8, 7)
        for m in (0, 1):
            if sleeve == SHORT:
                c.stitch('M42 330C70 346 106 358 140 362', light, m)
                c.stitch('M40 336C70 352 106 364 138 368', light, m)
            else:
                cuff = fill('M43 556C66 568 94 573 117 571L112 606C92 608 64 604 38 592Z', m) * fill(LONG, m)
                c.groove(stroke('M43 556C66 568 94 573 117 571', 2.5, m), 4)
                if shape == 'crew':
                    c.rib(cuff)
        torso = fill(TORSO)
        c.piece(torso, color, 5, 9, 7)
        for m in (0, 1):
            c.groove(stroke('M148 141C154 188 160 240 161 296', 1.6, m), 1.7)
        if shape == 'tee':
            for y0, w in ((400, 36), (452, 8)):
                c.paint(inside(fill(f'M100 {y0 + 120}L500 {y0}V{y0 + w}L100 {y0 + 120 + w}Z'), torso), accent)
        if shape == 'boxy':
            art = np.maximum.reduce([stroke(p, 6.5) for p in ('M212 250H388V514H212V247', 'M212 382H388', 'M212 300H388', 'M212 464H388', 'M300 300V464')])
            ball = raster(lambda d, k: d.ellipse([331 * k, 327 * k, 357 * k, 353 * k], fill=255))
            ink = np.maximum(art, ball) * np.clip(.93 + noise(rng, 5) * .06, 0, 1)
            c.paint(ink, accent, .94)
        if shape == 'crew':
            c.piece(fill('M274 262H326V288H274Z'), accent, 12, 3, 2)
            c.paint(stroke('M282 275H318', 2.4), color, .85)
            c.stitch('M277 265H323V285H277V265', False)
            hem = inside(fill('M140 604C200 620 400 620 460 604V670H140Z'), torso)
            c.groove(stroke('M154 604C200 620 400 620 446 604', 2.5), 4)
            c.rib(hem)
        elif shape != 'jacket':
            c.stitch('M155 622C200 637 400 637 445 622', light)
            c.stitch('M155 615C200 630 400 630 445 615', light)
        if shape == 'jacket':
            c.paint(inside(fill('M130 130L300 300L470 130V262L300 432L130 262Z'), torso), accent)
            for v in ('M130 130L300 300L470 130', 'M130 262L300 432L470 262'):
                c.groove(inside(stroke(v, 2), torso), 2.4)
            collar = fill('M220 114C221 88 226 70 234 58C270 72 330 72 366 58C374 70 379 88 380 114C356 152 244 152 220 114Z')
            c.piece(collar, color, 9, 8, 9)
            c.groove(stroke('M220 114C244 152 356 152 380 114', 2.5), 4)
            c.piece(stroke('M300 70V646', 13), color, 13, 4, 5)
            c.groove(stroke('M300 70V646', 5), 3, 1.4)
            teeth = stroke('M300 72V646', 4.4, dash=(1.6, 1.5))
            c.height += teeth * 1.6
            c.paint(stroke('M300 72V646', 4.4), '#15171a', .85)
            c.paint(teeth, '#b9bdc2', .8)
            c.piece(fill('M295 150H305V186H295Z'), '#c9ccd0', 20, 2, 4)
            for m in (0, 1):
                c.groove(stroke('M196 480L236 562', 4, m), 5, 1.8)
                c.paint(stroke('M196 480L236 562', 2.6, m), linear(color) * .15, .8)
            c.stitch('M155 626C200 641 400 641 445 626', light)
        elif shape == 'polo':
            c.piece(fill('M284 150H316V292H284Z'), color, 12, 3, 4)
            c.stitch('M288 152V288H312V152', light)
            c.groove(stroke('M300 150V290', 1.5), 1)
            for y0 in (198, 232, 266):
                b = raster(lambda d, k: d.ellipse([294.5 * k, (y0 - 5.5) * k, 305.5 * k, (y0 + 5.5) * k], fill=255))
                c.piece(b, accent, 18, 2, 4)
                c.gloss += b * .5
                c.paint(raster(lambda d, k: [d.ellipse([(300 + a - 1) * k, (y0 - 1) * k, (300 + a + 1) * k, (y0 + 1) * k], fill=255) for a in (-2, 2)]), '#101010', .8)
            for m in (0, 1):
                c.piece(fill('M224 98C212 106 205 118 203 129C224 160 250 186 276 205C287 188 295 170 301 151C268 145 240 126 224 98Z', m), accent, 15, 6, 8)
                c.stitch('M211 129C232 156 254 178 274 194C282 182 288 170 293 157', False, m)
        else:
            rib = stroke(NECK, 14 if shape == 'crew' else 12)
            c.piece(rib, color, 11, 5, 5)
            c.rib(rib, 40)
            c.stitch('M214 116C240 164 360 164 386 116', light)
    if shape == 'jacket':
        c.gloss += .13
    return c


def fabric(shape, rng):
    y, x = np.mgrid[0:H, 0:W].astype(np.float32)
    grain = noise(rng, 2, 4) * .07 + rng.standard_normal((H, W)).astype(np.float32) * .07
    if shape == 'polo':
        grain += np.sin(x * 1.05) * np.sin(y * 1.05) * .28
    if shape == 'singlet':
        grain -= (np.sin(x * .9) * np.sin(y * .9 + np.pi * (np.floor(x * .9 / np.pi) % 2)) > .72) * .7
    if shape == 'jacket':
        grain *= .35
    if shape == 'crew':
        grain *= 1.35
    return grain


def garment(name, color_name, rng):
    shape = PRODUCTS[name][0]
    color, accent = PALETTE[color_name]
    c = build(shape, color, accent, rng)
    fold = folds(rng, shape) * (.55 if shape == 'skirt' else 1)
    # Lipatan menarik kain, jadi garis dan jahitan ikut melengkung.
    gy, gx = np.gradient(gaussian_filter(fold, 11))
    y, x = np.mgrid[0:H, 0:W].astype(np.float32)
    dy = gy * 20 + noise(rng, 300) * 6 + noise(rng, 110) * 1.2
    dx = gx * 20 + noise(rng, 300) * 6 + noise(rng, 110) * 1.2
    bend = lambda a: map_coordinates(a, [y + dy, x + dx], order=1)
    col = np.dstack([bend(c.color[..., i]) for i in range(3)])
    alpha = bend(c.alpha)
    solid = np.maximum(alpha, 1e-3)[..., None]
    col = col / solid
    edge = np.clip(distance_transform_edt(alpha > .5) / 26, 0, 1)
    height = gaussian_filter(bend(c.height), .7) + fold * 1.9 * (.4 + .6 * edge)
    return col, alpha, height, bend(c.gloss), fabric(shape, rng)


SUN = np.array([-.64, -.62, .56]) / np.linalg.norm([-.64, -.62, .56])


def light(col, height, gloss, grain, rng):
    gy, gx = np.gradient(height)
    ry, rx = np.gradient(grain)
    nx, ny = -(gx + rx * .55), -(gy + ry * .55)
    nz = np.ones_like(nx)
    length = np.sqrt(nx * nx + ny * ny + 1)
    nx, ny, nz = nx / length, ny / length, nz / length
    diffuse = np.clip(nx * SUN[0] + ny * SUN[1] + nz * SUN[2], 0, None)
    shade = cast(height)
    ao = np.clip(1 + (height - gaussian_filter(height, 9)) * .045 + (height - gaussian_filter(height, 34)) * .018, .35, 1.12)
    sun = np.array([1.62, 1.42, 1.12]) * (diffuse * shade)[..., None]
    sky = np.array([.17, .21, .29]) * (ao * (.75 + .25 * nz))[..., None]
    bounce = np.array([.05, .05, .05])
    half = SUN + [0, 0, 1]
    half /= np.linalg.norm(half)
    spec = np.clip(nx * half[0] + ny * half[1] + nz * half[2], 0, 1)
    sheen = (gloss * spec ** 42 * .55 + .012 * (1 - nz)) * shade
    return col * (sun + sky + bounce) + sheen[..., None] * np.array([1.1, 1, .88])


def toward_sun(a, distance, fill=None):
    """Menggeser gambar menjauhi matahari; tepi yang kosong diisi, bukan dibungkus dari sisi lain."""
    ux, uy = SUN[:2] / np.hypot(SUN[0], SUN[1])
    dy, dx = round(-uy * distance), round(-ux * distance)
    if not (dy or dx):
        return a
    mode = {'mode': 'edge'} if fill is None else {'constant_values': fill}
    return np.pad(a[:a.shape[0] - dy, :a.shape[1] - dx], ((dy, 0), (dx, 0)), **mode)


def cast(height, steps=26):
    """Bayangan kain pada kain lain: telusuri permukaan ke arah matahari."""
    slope = SUN[2] / np.hypot(SUN[0], SUN[1])
    block = np.zeros_like(height)
    for i in range(1, steps):
        d = i * 1.7
        shifted = toward_sun(height, d)
        block = np.maximum(block, np.clip((shifted - height - d * slope * .8) / 2.2, 0, 1))
    return 1 - gaussian_filter(block, 1.3) * .85


def tone(rgb, rng, grain=.010):
    rgb = np.clip(rgb, 0, None)
    rgb = rgb * (1 + rgb / 5.5) / (1 + rgb * .62) * 1.18
    out = np.clip(rgb, 0, 1) ** (1 / 2.2)
    out = out + (out - gaussian_filter(out, (1.1, 1.1, 0))) * .25
    film = gaussian_filter(rng.standard_normal(out.shape[:2]), .6)[..., None] * grain * 1.7
    return np.clip(out + film, 0, 1)


def court(rng, h, w, lines=None):
    """Permukaan akrilik lapangan dengan pasir halus dan garis putih yang mulai aus."""
    y, x = np.mgrid[0:h, 0:w].astype(np.float32)
    sh = (h, w)
    sand = noise(rng, 2.4, shape=sh) * .55 + noise(rng, 5.5, shape=sh) * .45 + rng.standard_normal(sh).astype(np.float32) * .3
    col = np.ones((h, w, 3), np.float32) * linear('#235f9f')
    col *= (1 + noise(rng, 420, shape=sh) * .05 + noise(rng, 60, shape=sh) * .03 + sand * .045)[..., None]
    a = np.radians(rng.uniform(-24, -10))
    cx, cy = w * rng.uniform(.2, .34), h * rng.uniform(.7, .82)
    if lines:
        a, cx, cy = np.radians(lines[0]), lines[1], lines[2]
    u = (x - cx) * np.cos(a) + (y - cy) * np.sin(a)
    v = -(x - cx) * np.sin(a) + (y - cy) * np.cos(a)
    half = 36
    soft = lambda d: np.clip(half - np.abs(d) + noise(rng, 9, shape=sh) * 1.1 + .5, 0, 1)
    line = np.maximum(soft(v), soft(u) * (v > 0))
    wear = np.clip(1.25 + sand * .22 + noise(rng, 130, shape=sh) * .12, 0, 1)
    m = (line * wear)[..., None]
    col = col * (1 - m) + linear('#e9ebe8') * m
    return col, sand * .3 + line * .9


def leaves(rng, h, w):
    """Bayangan daun yang kabur di sudut, dari pohon di pinggir lapangan."""
    img = Image.new('L', (w // 4, h // 4), 0)
    d = ImageDraw.Draw(img)
    for _ in range(3):
        base = np.array([w / 4 * rng.uniform(.72, 1.12), -h / 4 * rng.uniform(.0, .06)])
        a = np.radians(rng.uniform(95, 165))
        spine = [base + t * 190 * np.array([np.cos(a + t * .5), np.sin(a + t * .5)]) for t in np.linspace(0, 1, 26)]
        for i, p in enumerate(spine[2:]):
            for side in (-1, 1):
                b = a + side * (1.05 - i * .012)
                tip = p + 62 * np.sin(np.pi * (i + 4) / 32) * np.array([np.cos(b), np.sin(b)])
                n = np.array([-np.sin(b), np.cos(b)]) * 3.4
                mid = (p + tip) / 2
                d.polygon([tuple(p), tuple(mid + n), tuple(tip), tuple(mid - n)], fill=255)
    return zoom(gaussian_filter(np.asarray(img, np.float32) / 255, 2.2), 4, order=1)[:h, :w]


def place(ground, bumps, a, height, lit, rng, scale=1):
    """Meletakkan benda di atas lapangan. Kain setebal beberapa milimeter, jadi bayangannya sempit."""
    body = np.where(a > .5, np.maximum(height, 4 * scale) * .7 + 11 * scale, 0)
    shadow = np.zeros(a.shape, np.float32)
    for i in range(1, int(44 * max(scale, 1))):
        reach = toward_sun(body, i, 0)
        shadow = np.maximum(shadow, np.clip((reach - i * .5) / 6, 0, 1))
    shadow = np.maximum(gaussian_filter(shadow, 1.8 * scale), gaussian_filter((a > .5).astype(np.float32), 13 * scale) * .42)
    flat = np.zeros(a.shape)
    floor = light(ground, bumps, flat, flat, rng)
    floor = floor * (1 - shadow[..., None] * (1 - np.array([.20, .24, .32])))
    return floor * (1 - a[..., None]) + lit * a[..., None]


# Titik tengah foto dekat, dalam satuan gambar.
FOCUS = {'tee': (352, 500), 'boxy': (330, 350), 'polo': (300, 208), 'singlet': (318, 250), 'shorts': (300, 268), 'skirt': (316, 292), 'crew': (300, 216), 'jacket': (300, 206)}


def closeup(job):
    """Memperbesar permukaan kain, lalu menenun ulang benangnya pada ukuran yang lebih halus."""
    name, color, folder = job
    rng = np.random.default_rng(zlib.crc32(f'{name}-{color}'.encode()))
    shape = PRODUCTS[name][0]
    col, alpha, height, gloss, _ = garment(name, color, rng)
    k, cw, ch = 2.4, 500, 625
    x0, y0 = int(FOCUS[shape][0] * S - cw / 2), int(FOCUS[shape][1] * S - ch / 2)
    big = lambda a: zoom(a[y0:y0 + ch, x0:x0 + cw], k, order=3)
    col = np.clip(np.dstack([big(col[..., i]) for i in range(3)]), 0, 1)
    a = np.clip((big(alpha) - .35) / .5, 0, 1)
    height, gloss = big(height) * k, big(gloss)
    h, w = a.shape
    y, x = np.mgrid[0:h, 0:w].astype(np.float32)
    drift = gaussian_filter(height, 6) * .05
    u, v = x + drift + noise(rng, 90, shape=(h, w)) * 1.2, y + drift
    if shape == 'jacket':
        weave = np.maximum(np.sin(u * 1.3), np.sin(v * 1.3)) * .22
    elif shape == 'polo':
        weave = np.sin(u * .62) * np.sin(v * .62) * 1.25
    elif shape == 'singlet':
        row = np.floor(v / 9)
        hole = np.hypot((u + row % 2 * 4.5) % 9 - 4.5, v % 9 - 4.5) < 1.9
        weave = -gaussian_filter(hole.astype(np.float32), .7) * 2.6 + np.sin(u * 1.4) * .15
        col = col * (1 - gaussian_filter(hole.astype(np.float32), .6) * .55)[..., None]
    else:
        # Rajutan jersey: deretan huruf V.
        weave = np.sin((v + np.abs(u % 5.2 - 2.6) * 1.5) * 1.35) * .5 + np.cos(u * 2 * np.pi / 5.2) * .4
    fuzz = gaussian_filter(rng.standard_normal((h, w)), .9).astype(np.float32) * (.9 if shape == 'crew' else .5)
    lit = light(col, height, gloss, (weave + fuzz) * a, rng)
    ground, bumps = court(rng, h, w)
    scene = place(ground, bumps, a, height, lit, rng, 1.8)
    # Fokus sempit: tepi foto sedikit kabur seperti lensa makro.
    away = np.clip(np.hypot((x / w - .5) * 1.1, y / h - .5) * 2.1 - .5, 0, 1)[..., None]
    soft = gaussian_filter(scene, (4.5, 4.5, 0))
    scene = scene * (1 - away) + soft * away
    img = tone(scene * (1.05 - .22 * (x / w * .5 + y / h * .5))[..., None], rng, .008)
    slug = f'{name}-{color}-dekat'
    Image.fromarray((img * 255).astype(np.uint8)).resize((1000, 1250), Image.LANCZOS).save(folder / f'{slug}.webp', quality=78, method=6)
    return slug


# (baju, warna, x tengah, y tengah, skala, putaran); benda lain: ('bola' | 'kopi', x, y).
LOOKS = {
    'lari': [('singlet-putaran', 'senja', 1010, 500, .60, 9), ('kaos-lari-lintas', 'hijau', 1395, 372, .60, -8), ('celana-pendek-laju-5-inci', 'hitam', 1770, 452, .60, 7)],
    'lapangan': [('rok-rally', 'hijau', 1030, 470, .60, 8), ('polo-baseline', 'gading', 1440, 395, .62, -6), ('celana-pendek-servis', 'hijau', 1815, 470, .58, 11), ('bola', 1215, 655), ('bola', 1262, 708), ('bola', 800, 250)],
    'santai': [('crewneck-jeda', 'senja', 1090, 410, .60, -7), ('kaos-boxy-selepas-main', 'gading', 1520, 415, .60, 6), ('kopi', 1815, 270), ('bola', 1850, 610)],
}

# Foto pembuka beranda: (lebar, tinggi kelipatan 4, (sudut garis, x, y), isi). Ruang judul: kiri di layar lebar, atas di ponsel.
HEROES = {
    'hero': (2400, 1352, (-14, 960, 1255), [('singlet-putaran', 'senja', 1330, 850, .74, 10), ('polo-baseline', 'gading', 1790, 690, .86, -6), ('celana-pendek-laju-5-inci', 'hitam', 2240, 900, .78, 9), ('bola', 985, 965), ('bola', 925, 1030)]),
    'hero-ponsel': (1200, 1600, (-14, 260, 1290), [('singlet-putaran', 'senja', 380, 1270, .60, 10), ('polo-baseline', 'gading', 760, 1190, .64, -6), ('bola', 232, 925)]),
}


def look(job):
    session, folder = job
    w, h, lines, items = HEROES.get(session) or (2000, 800, None, LOOKS[session])
    rng = np.random.default_rng(zlib.crc32(session.encode()))
    ground, bumps = court(rng, h, w, lines)
    col, a, height, gloss, grain = np.zeros((h, w, 3), np.float32), *(np.zeros((h, w), np.float32) for _ in range(4))
    y, x = np.mgrid[0:h, 0:w].astype(np.float32)
    for item in items:
        if item[0] == 'bola':
            r = 25
            d = np.hypot(x - item[1], y - item[2])
            m = np.clip(r - d + .5, 0, 1)
            z = np.sqrt(np.clip(r * r - d * d, 0, None))
            t = rng.uniform(0, 3)
            px, py = (x - item[1]) * np.cos(t) + (y - item[2]) * np.sin(t), (y - item[2]) * np.cos(t) - (x - item[1]) * np.sin(t)
            seam = np.maximum(np.clip(1.8 - np.abs(np.hypot(px - 27, py) - 20), 0, 1), np.clip(1.8 - np.abs(np.hypot(px + 27, py) - 20), 0, 1))
            c = linear('#c6da35') * (1 - seam[..., None] * .8) + seam[..., None] * .62
            hh, gg, gr = z * 1.5 + 4, 0 * z, gaussian_filter(rng.standard_normal((h, w)), .8) * .9
        elif item[0] == 'kopi':
            d = np.hypot(x - item[1], y - item[2])
            handle = np.clip(6 - np.abs(np.hypot(x - item[1] - 58, y - item[2] + 14) - 13), 0, 1) * (d > 50)
            m = np.clip(92 - d + .5, 0, 1)
            cup, inside_cup = np.clip(54 - d, 0, 1), np.clip(48 - d, 0, 1)
            crema = np.clip((d - 34 + noise(rng, 22, shape=(h, w)) * 4) / 14, 0, 1)
            brown = linear('#3b2114') * (1 - crema[..., None]) + linear('#9a6236') * crema[..., None]
            c = np.where(inside_cup[..., None] > .5, brown, linear('#efece4'))
            hh = 5 + 5 * np.clip((d - 62) / 30, 0, 1) + gaussian_filter(np.maximum(cup, handle), 1.5) * 26 - gaussian_filter(inside_cup, 1.5) * 9
            gg, gr = np.full((h, w), .5), 0 * d
        else:
            name, color, cx, cy, scale, turn = item
            f = garment(name, color, np.random.default_rng(zlib.crc32(f'{name}-{color}'.encode())))
            t = np.radians(turn)
            sx = ((x - cx) * np.cos(t) + (y - cy) * np.sin(t)) / scale + W / 2
            sy = ((y - cy) * np.cos(t) - (x - cx) * np.sin(t)) / scale + 372 * S
            take = lambda v: map_coordinates(gaussian_filter(v, .45 / scale), [sy, sx], order=1)
            m = np.clip((take(f[1]) - .35) / .5, 0, 1)
            c = np.dstack([take(f[0][..., i]) for i in range(3)])
            hh, gg, gr = take(f[2]) * scale, take(f[3]), take(f[4]) * scale
        on = m > .5
        # Benda di atas benda lain ikut terangkat.
        height = np.where(on, hh + gaussian_filter(np.where(a > .5, height * .5 + 8, 0), 5), height)
        gloss, grain = np.where(on, gg, gloss), np.where(on, gr, grain)
        col = col * (1 - m[..., None]) + c * m[..., None]
        a = np.maximum(a, m)
    lit = light(col, height, gloss, grain, rng)
    scene = place(ground, bumps, a, height, lit, rng, .8)
    scene = scene * (1 - leaves(rng, h, w)[..., None] * (1 - np.array([.36, .42, .54])))
    # Sisi tempat judul diletakkan lebih teduh: kiri, atau atas pada foto tegak.
    title = y / (h * .55) if h > w else x / (w * .45)
    shade = 1.04 - .5 * np.clip(1 - title, 0, 1) - .12 * (y / h)
    img = tone(scene * shade[..., None], rng)
    slug = session if session in HEROES else f'jadwal-{session}'
    Image.fromarray((img * 255).astype(np.uint8)).save(folder / f'{slug}.webp', quality=80, method=6)
    return slug


def render(job):
    name, color, folder = job
    rng = np.random.default_rng(zlib.crc32(f'{name}-{color}'.encode()))
    col, alpha, height, gloss, grain = garment(name, color, rng)
    slug = f'{name}-{color}'

    lit = light(col, height, gloss, grain, rng)
    cut = np.dstack([tone(lit, rng, .006), np.clip((alpha - .35) / .5, 0, 1)])
    Image.fromarray((cut * 255).astype(np.uint8)).resize((900, 1080), Image.LANCZOS).save(folder / f'{slug}-potong.webp', quality=86, method=6)

    h, w = 1500, 1200
    top = {'shorts': 48, 'skirt': 48}.get(PRODUCTS[name][0], 24)
    pad = lambda a: np.pad(a, ((top, h - H - top),) + ((0, 0),) * (a.ndim - 1))
    ground, bumps = court(rng, h, w)
    a = pad(np.clip((alpha - .35) / .5, 0, 1))
    hg = pad(height)
    scene = place(ground, bumps, a, hg, pad(lit), rng)
    tree = leaves(rng, h, w)[..., None]
    scene = scene * (1 - tree * (1 - np.array([.36, .42, .54])))
    y, x = np.mgrid[0:h, 0:w]
    fall = 1.06 - .20 * (x / w * .5 + y / h * .5) - .16 * (((x / w - .5) ** 2 + (y / h - .5) ** 2) * 2)
    img = tone(gaussian_filter(scene * fall[..., None], (.45, .45, 0)), rng)
    Image.fromarray((img * 255).astype(np.uint8)).resize((1000, 1250), Image.LANCZOS).save(folder / f'{slug}.webp', quality=80, method=6)
    return slug


if __name__ == '__main__':
    out = Path(sys.argv[1] if len(sys.argv) > 1 else 'database/seeders/foto')
    out.mkdir(parents=True, exist_ok=True)
    only = sys.argv[2:]
    jobs = [(look, (session, out)) for session in LOOKS if not only or f'jadwal-{session}' in only]
    jobs += [(look, (hero, out)) for hero in HEROES if hero in only]
    for n, (_, colors) in PRODUCTS.items():
        for c in colors:
            jobs += [(make, (n, c, out)) for make, suffix in ((render, ''), (closeup, '-dekat')) if not only or f'{n}-{c}{suffix}' in only]
    with ProcessPoolExecutor(6) as pool:
        for done in [pool.submit(make, job) for make, job in jobs]:
            print(done.result(), flush=True)
