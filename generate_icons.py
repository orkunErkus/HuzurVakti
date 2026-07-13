from PIL import Image, ImageDraw, ImageFilter
import os, math

def create_icon(size, path):
    img = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    draw = ImageDraw.Draw(img)
    s = size / 512.0

    for y in range(size):
        t = y / size
        r = int(8 + t * 15)
        g = int(90 + t * 40)
        b = int(60 + t * 30)
        draw.line([(0, y), (size, y)], fill=(r, g, b, 255))

    pad = int(size * 0.03)
    rad = int(size * 0.13)
    draw.rounded_rectangle(
        [pad, pad, size - pad, size - pad],
        radius=rad,
        fill=(13, 94, 67, 240)
    )

    overlay = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    od = ImageDraw.Draw(overlay)
    cx = size // 2

    ground_y = int(430 * s)
    ground_w = int(240 * s)
    od.rectangle(
        [cx - ground_w, ground_y, cx + ground_w, ground_y + int(12*s)],
        fill=(255, 255, 255, 200)
    )

    body_w = int(160 * s)
    body_h = int(130 * s)
    body_top = ground_y - body_h
    od.rounded_rectangle(
        [cx - body_w, body_top, cx + body_w, ground_y],
        radius=int(6*s),
        fill=(255, 255, 255, 210)
    )

    for side in [-1, 1]:
        col_x = cx + side * int(95 * s)
        col_w = int(16 * s)
        col_h = int(140 * s)
        col_top = body_top - int(20 * s)
        od.rounded_rectangle(
            [col_x - col_w, col_top, col_x + col_w, ground_y],
            radius=int(4*s),
            fill=(255, 255, 255, 220)
        )
        cap_w = int(24 * s)
        cap_h = int(6 * s)
        od.rounded_rectangle(
            [col_x - cap_w, col_top - cap_h, col_x + cap_w, col_top + int(4*s)],
            radius=int(3*s),
            fill=(255, 255, 255, 230)
        )

    dome_rx = int(90 * s)
    dome_ry = int(60 * s)
    dome_cy = body_top + int(5 * s)
    od.ellipse(
        [cx - dome_rx, dome_cy - dome_ry, cx + dome_rx, dome_cy + dome_ry - int(15*s)],
        fill=(255, 255, 255, 215)
    )

    drum_w = int(70 * s)
    drum_h = int(28 * s)
    drum_top = dome_cy - dome_ry + int(8 * s)
    od.rounded_rectangle(
        [cx - drum_w, drum_top, cx + drum_w, drum_top + drum_h],
        radius=int(3*s),
        fill=(255, 255, 255, 205)
    )

    for i in range(7):
        vx = cx - drum_w + int((i + 1) * drum_w * 2 / 8)
        vw = int(8 * s)
        vh = int(16 * s)
        vy = drum_top + int(6 * s)
        od.rounded_rectangle(
            [vx - vw, vy, vx + vw, vy + vh],
            radius=int(4*s),
            fill=(13, 94, 67, 180)
        )

    spire_w = int(5 * s)
    spire_h = int(65 * s)
    spire_top = drum_top - spire_h
    od.rectangle(
        [cx - spire_w, spire_top, cx + spire_w, drum_top],
        fill=(255, 255, 255, 225)
    )

    orb_r = int(12 * s)
    od.ellipse(
        [cx - orb_r, spire_top - orb_r, cx + orb_r, spire_top + orb_r],
        fill=(255, 255, 255, 230)
    )

    cr = int(20 * s)
    ccx = cx
    ccy = spire_top - orb_r - cr - int(8*s)
    od.ellipse(
        [ccx - cr, ccy - cr, ccx + cr, ccy + cr],
        fill=(255, 255, 255, 220)
    )
    od.ellipse(
        [ccx - cr + int(8*s), ccy - cr - int(2*s), ccx + cr + int(8*s), ccy + cr - int(2*s)],
        fill=(13, 94, 67, 240)
    )

    pts = []
    for i in range(10):
        a = math.pi * i / 5 - math.pi / 2
        r2 = int(9*s) if i % 2 == 0 else int(4*s)
        pts.append((ccx + int(18*s) + r2 * math.cos(a), ccy - int(10*s) + r2 * math.sin(a)))
    od.polygon(pts, fill=(255, 255, 255, 220))

    door_w = int(30 * s)
    door_h = int(55 * s)
    door_top = ground_y - door_h
    od.rounded_rectangle(
        [cx - door_w, door_top, cx + door_w, ground_y],
        radius=door_w,
        fill=(13, 94, 67, 160)
    )

    for side in [-1, 1]:
        min_x = cx + side * int(200 * s)
        min_w = int(18 * s)
        min_base = ground_y
        min_h = int(200 * s)
        min_top = min_base - min_h
        od.rounded_rectangle(
            [min_x - min_w, min_top, min_x + min_w, min_base],
            radius=int(3*s),
            fill=(255, 255, 255, 215)
        )

        bcap_w = int(28 * s)
        bcap_h = int(6 * s)
        od.rounded_rectangle(
            [min_x - bcap_w, min_top - bcap_h, min_x + bcap_w, min_top + int(6*s)],
            radius=int(3*s),
            fill=(255, 255, 255, 225)
        )

        cone_h = int(80 * s)
        cone_w = int(14 * s)
        pts = [
            (min_x - cone_w, min_top - bcap_h + int(4*s)),
            (min_x + cone_w, min_top - bcap_h + int(4*s)),
            (min_x, min_top - bcap_h - cone_h)
        ]
        od.polygon(pts, fill=(255, 255, 255, 225))

        tip_y = min_top - bcap_h - cone_h
        tip_orb = int(5 * s)
        od.ellipse(
            [min_x - tip_orb, tip_y - tip_orb * 2, min_x + tip_orb, tip_y],
            fill=(255, 255, 255, 230)
        )

        mcr = int(12 * s)
        mccy = tip_y - tip_orb * 2 - mcr - int(4*s)
        od.ellipse(
            [min_x - mcr, mccy - mcr, min_x + mcr, mccy + mcr],
            fill=(255, 255, 255, 220)
        )
        od.ellipse(
            [min_x - mcr + int(5*s), mccy - mcr - int(1*s), min_x + mcr + int(5*s), mccy + mcr - int(1*s)],
            fill=(13, 94, 67, 240)
        )

        for j in range(3):
            bw_y = min_top + int(j * 50 * s)
            bw_w = int(10 * s)
            bw_h = int(14 * s)
            od.rounded_rectangle(
                [min_x - bw_w, bw_y, min_x + bw_w, bw_y + bw_h],
                radius=int(5*s),
                fill=(13, 94, 67, 120)
            )

        ring_y = min_top + int(80 * s)
        ring_w = int(24 * s)
        ring_h = int(5 * s)
        od.rounded_rectangle(
            [min_x - ring_w, ring_y, min_x + ring_w, ring_y + ring_h],
            radius=int(2*s),
            fill=(255, 255, 255, 230)
        )

    glow = Image.new("RGBA", (size, size), (0, 0, 0, 0))
    gd = ImageDraw.Draw(glow)
    for ring in range(4):
        r = int((10 + ring * 5) * s)
        alpha = 25 - ring * 6
        gd.ellipse(
            [ccx + int(18*s) - r, ccy - int(10*s) - r, ccx + int(18*s) + r, ccy - int(10*s) + r],
            fill=(255, 255, 220, max(alpha, 5))
        )

    img = Image.alpha_composite(img, overlay)
    img = Image.alpha_composite(img, glow)

    img.save(path, "PNG")
    print(f"  {os.path.basename(path)}: {size}x{size}, {os.path.getsize(path)} bytes")

out = r"C:\nodejs-mysql\HuzurVakti\public\images\icons"
os.makedirs(out, exist_ok=True)

for s in [72, 96, 128, 144, 192, 256, 384, 512]:
    create_icon(s, os.path.join(out, f"icon-{s}x{s}.png"))

img = Image.new("RGBA", (32, 32), (13, 94, 67, 255))
d = ImageDraw.Draw(img)
d.rounded_rectangle([2, 2, 30, 30], radius=4, fill=(13, 94, 67, 255))
d.rectangle([8, 18, 24, 24], fill=(255, 255, 255, 220))
d.rectangle([10, 14, 22, 18], fill=(255, 255, 255, 220))
d.ellipse([11, 8, 21, 15], fill=(255, 255, 255, 220))
d.rectangle([15, 4, 17, 8], fill=(255, 255, 255, 230))
d.ellipse([14, 2, 18, 5], fill=(255, 255, 255, 230))
d.ellipse([13, 0, 18, 4], fill=(255, 255, 255, 220))
d.ellipse([15, -1, 20, 3], fill=(13, 94, 67, 255))
img.save(os.path.join(out, "favicon-32x32.png"), "PNG")
print(f"  favicon-32x32.png: 32x32, {os.path.getsize(os.path.join(out, 'favicon-32x32.png'))} bytes")
print("\nTamamlandi!")
