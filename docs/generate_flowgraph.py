# -*- coding: utf-8 -*-
"""Flowgraph white-box BookingService::validasiSlot()."""

from pathlib import Path

OUT = Path(__file__).with_name("flowgraph-validasi-slot.svg")

W, H = 1480, 1980


def esc(s: str) -> str:
    return (
        s.replace("&", "&amp;")
        .replace("<", "&lt;")
        .replace(">", "&gt;")
    )


parts = []
parts.append(f'<?xml version="1.0" encoding="UTF-8"?>')
parts.append(
    f'<svg xmlns="http://www.w3.org/2000/svg" width="{W}" height="{H}" viewBox="0 0 {W} {H}">'
)
parts.append('<rect width="100%" height="100%" fill="#ffffff"/>')
parts.append(
    """<defs>
  <marker id="arr" markerWidth="10" markerHeight="8" refX="9" refY="4" orient="auto">
    <path d="M0,0 L10,4 L0,8 Z" fill="#1a2b22"/>
  </marker>
</defs>"""
)

parts.append(
    '<text x="740" y="36" text-anchor="middle" font-family="Segoe UI, Arial" font-size="22" font-weight="700" fill="#15241c">Flowgraph White Box — BookingService::validasiSlot()</text>'
)
parts.append(
    '<text x="740" y="58" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" fill="#5d6f66">DUPL 2.1.1 · node lingkaran = langkah · belah ketupat = keputusan</text>'
)

# legend
parts.append('<rect x="40" y="74" width="1400" height="78" rx="8" fill="#f4f7f5" stroke="#c5d4cb"/>')
parts.append('<text x="58" y="96" font-family="Segoe UI, Arial" font-size="12" font-weight="700" fill="#1f7a4d">LEGENDA</text>')
parts.append('<circle cx="78" cy="122" r="14" fill="#eef8f1" stroke="#1f7a4d" stroke-width="2"/>')
parts.append('<text x="78" y="126" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" font-weight="700">1</text>')
parts.append('<text x="100" y="126" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Node proses</text>')
parts.append('<polygon points="250,108 268,122 250,136 232,122" fill="#fff8e8" stroke="#b7791f" stroke-width="2"/>')
parts.append('<text x="250" y="126" text-anchor="middle" font-family="Segoe UI, Arial" font-size="10" font-weight="700">D</text>')
parts.append('<text x="278" y="126" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Node keputusan</text>')
parts.append('<circle cx="430" cy="122" r="14" fill="#fff5f5" stroke="#b42318" stroke-width="2"/>')
parts.append('<text x="452" y="126" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Node error / selesai</text>')
parts.append('<line x1="640" y1="122" x2="700" y2="122" stroke="#1a2b22" stroke-width="2" marker-end="url(#arr)"/>')
parts.append('<text x="712" y="126" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Alur</text>')
parts.append('<text x="780" y="126" font-family="Segoe UI, Arial" font-size="12" fill="#1f4d36" font-weight="700">[Ya] / [Tidak]</text>')
parts.append('<text x="920" y="126" font-family="Segoe UI, Arial" font-size="12" fill="#33443b">Label cabang keputusan</text>')
parts.append(
    '<text x="58" y="144" font-family="Segoe UI, Arial" font-size="11" fill="#5d6f66">V(G) = jumlah predicate + 1. Predicate: D1–D10. Jadi cyclomatic complexity = 11.</text>'
)


def circle(n, x, y, label, kind="proc"):
    if kind == "err":
        fill, stroke = "#fff5f5", "#b42318"
    elif kind == "end":
        fill, stroke = "#eef3f8", "#2f5d8a"
    else:
        fill, stroke = "#eef8f1", "#1f7a4d"
    parts.append(
        f'<circle cx="{x}" cy="{y}" r="22" fill="{fill}" stroke="{stroke}" stroke-width="2.2"/>'
    )
    parts.append(
        f'<text x="{x}" y="{y+5}" text-anchor="middle" font-family="Segoe UI, Arial" font-size="13" font-weight="700" fill="#15241c">{n}</text>'
    )
    parts.append(
        f'<text x="{x+32}" y="{y+5}" font-family="Segoe UI, Arial" font-size="12" fill="#15241c">{esc(label)}</text>'
    )


def diamond(n, x, y, label):
    parts.append(
        f'<polygon points="{x},{y-28} {x+34},{y} {x},{y+28} {x-34},{y}" fill="#fff8e8" stroke="#b7791f" stroke-width="2.2"/>'
    )
    parts.append(
        f'<text x="{x}" y="{y+4}" text-anchor="middle" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="#7b4f12">{n}</text>'
    )
    parts.append(
        f'<text x="{x+44}" y="{y+4}" font-family="Segoe UI, Arial" font-size="12" fill="#15241c">{esc(label)}</text>'
    )


def arrow(x1, y1, x2, y2):
    parts.append(
        f'<line x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}" stroke="#1a2b22" stroke-width="1.8" marker-end="url(#arr)"/>'
    )


def poly(points):
    d = "M " + " L ".join(f"{x} {y}" for x, y in points)
    parts.append(
        f'<path d="{d}" fill="none" stroke="#1a2b22" stroke-width="1.8" marker-end="url(#arr)"/>'
    )


def tag(x, y, text, color="#1f4d36"):
    parts.append(
        f'<text x="{x}" y="{y}" font-family="Segoe UI, Arial" font-size="11" font-weight="700" fill="{color}">{esc(text)}</text>'
    )


# coordinates: main column
MX = 220
# nodes top to bottom
# 1 start, 2 normalize, D1, 3 err, D2, 4 err, 5 fetch, D3, 6 err, D4 loop, 7 return, 8 end ok
# inside loop: D5, D6, D7, D8, D9, D10

ys = {
    1: 190,
    2: 260,
    "D1": 340,
    3: 340,
    "D2": 430,
    4: 430,
    5: 520,
    "D3": 600,
    6: 600,
    "D4": 700,
    7: 700,
    "D5": 800,
    8: 800,
    "D6": 890,
    9: 890,
    "D7": 980,
    10: 980,
    "D8": 1070,
    11: 1070,
    "D9": 1160,
    "D10": 1250,
    12: 1250,
    13: 1380,
    14: 1470,
    15: 1560,
}

# draw main happy nodes
circle(1, MX, ys[1], "Mulai validasiSlot()")
circle(2, MX, ys[2], "Normalisasi id_jadwal[]")
diamond("D1", MX, ys["D1"], "id jadwal kosong?")
circle(3, 980, ys[3], "Error: Pilih minimal satu jam.", "err")
diamond("D2", MX, ys["D2"], "jumlah jam > 4?")
circle(4, 980, ys[4], "Error: Maksimal 4 jam.", "err")
circle(5, MX, ys[5], "Ambil slot dan urutkan")
diamond("D3", MX, ys["D3"], "jumlah slot ≠ jumlah id?")
circle(6, 980, ys[6], "Error: Jadwal tidak ditemukan.", "err")
diamond("D4", MX, ys["D4"], "masih ada slot berikutnya?")
circle(7, 980, ys[7], "Kembalikan daftar slot", "end")

diamond("D5", MX, ys["D5"], "lapangan / tanggal beda?")
circle(8, 980, ys[8], "Error: Harus lapangan dan tanggal sama.", "err")
diamond("D6", MX, ys["D6"], "lapangan nonaktif?")
circle(9, 980, ys[9], "Error: Lapangan tidak aktif.", "err")
diamond("D7", MX, ys["D7"], "status bukan tersedia?")
circle(10, 980, ys[10], "Error: Jam sudah tidak tersedia.", "err")
diamond("D8", MX, ys["D8"], "slot sudah dibooking?")
circle(11, 980, ys[11], "Error: Jam sudah dibooking.", "err")
diamond("D9", MX, ys["D9"], "ini slot pertama (i = 0)?")
diamond("D10", MX, ys["D10"], "jam tidak berurutan?")
circle(12, 980, ys[12], "Error: Jam harus berurutan.", "err")

circle(13, MX, ys[13], "Lanjut ke slot berikutnya")
circle(15, 980, ys[15], "Selesai gagal", "err")

# main vertical arrows
arrow(MX, ys[1] + 22, MX, ys[2] - 22)
arrow(MX, ys[2] + 22, MX, ys["D1"] - 28)
# D1
arrow(MX + 34, ys["D1"], 980 - 22, ys[3])
tag(MX + 70, ys["D1"] - 8, "[Ya]")
arrow(MX, ys["D1"] + 28, MX, ys["D2"] - 28)
tag(MX + 10, ys["D1"] + 48, "[Tidak]")
# D2
arrow(MX + 34, ys["D2"], 980 - 22, ys[4])
tag(MX + 70, ys["D2"] - 8, "[Ya]")
arrow(MX, ys["D2"] + 28, MX, ys[5] - 22)
tag(MX + 10, ys["D2"] + 50, "[Tidak]")
arrow(MX, ys[5] + 22, MX, ys["D3"] - 28)
# D3
arrow(MX + 34, ys["D3"], 980 - 22, ys[6])
tag(MX + 70, ys["D3"] - 8, "[Ya]")
arrow(MX, ys["D3"] + 28, MX, ys["D4"] - 28)
tag(MX + 10, ys["D3"] + 50, "[Tidak]")
# D4 loop?
arrow(MX + 34, ys["D4"], 980 - 22, ys[7])
tag(MX + 55, ys["D4"] - 10, "[Tidak]")
arrow(MX, ys["D4"] + 28, MX, ys["D5"] - 28)
tag(MX + 10, ys["D4"] + 52, "[Ya]")

# inside loop decisions to errors
for d, err, ykey in [
    ("D5", 8, "D5"),
    ("D6", 9, "D6"),
    ("D7", 10, "D7"),
    ("D8", 11, "D8"),
]:
    arrow(MX + 34, ys[ykey], 980 - 22, ys[ykey])
    tag(MX + 70, ys[ykey] - 8, "[Ya]")

arrow(MX, ys["D5"] + 28, MX, ys["D6"] - 28)
tag(MX + 10, ys["D5"] + 50, "[Tidak]")
arrow(MX, ys["D6"] + 28, MX, ys["D7"] - 28)
tag(MX + 10, ys["D6"] + 50, "[Tidak]")
arrow(MX, ys["D7"] + 28, MX, ys["D8"] - 28)
tag(MX + 10, ys["D7"] + 50, "[Tidak]")
arrow(MX, ys["D8"] + 28, MX, ys["D9"] - 28)
tag(MX + 10, ys["D8"] + 50, "[Tidak]")

# D9: i == 0 ? Ya skip D10 back to next slot; Tidak check D10
# Label carefully: "slot pertama?"
# Ya -> node 13 next
# Tidak -> D10
poly([(MX - 34, ys["D9"]), (90, ys["D9"]), (90, ys[13]), (MX - 22, ys[13])])
tag(100, ys["D9"] - 8, "[Ya]")
arrow(MX, ys["D9"] + 28, MX, ys["D10"] - 28)
tag(MX + 10, ys["D9"] + 50, "[Tidak]")

# D10
arrow(MX + 34, ys["D10"], 980 - 22, ys[12])
tag(MX + 70, ys["D10"] - 8, "[Ya]")
arrow(MX, ys["D10"] + 28, MX, ys[13] - 22)
tag(MX + 10, ys["D10"] + 50, "[Tidak]")

# loop back from 13 to D4
poly([(MX - 22, ys[13]), (60, ys[13]), (60, ys["D4"]), (MX - 34, ys["D4"])])
tag(68, (ys[13] + ys["D4"]) // 2, "ulang")

# success end
arrow(980, ys[7] + 22, 980, ys[14] - 22)
# wait node 7 is at x 980, node 14 at MX. Better place success end under node 7.
# I placed 14 at MX. Move success visually: arrow from 7 down to a success node near 980.
# I'll draw node 14 again? Already drew at MX. Let me instead connect 7 to 14 with a path, and also show 14 label already at MX which collides with loop.
# Fix by not using node 14 at MX. I'll add a success circle under node 7.

# error nodes to fail end
for n in (3, 4, 6, 8, 9, 10, 11, 12):
    # from right of error label area down the far right rail
    pass

poly([(1180, ys[3]), (1320, ys[3]), (1320, ys[15]), (980 + 22, ys[15])])
for y in (ys[4], ys[6], ys[8], ys[9], ys[10], ys[11], ys[12]):
    parts.append(
        f'<line x1="1240" y1="{y}" x2="1320" y2="{y}" stroke="#1a2b22" stroke-width="1.6"/>'
    )

# success from node 7
# node 7 label is to the right of circle at 980. Draw success node below it.
circle(14, 980, ys[14], "Selesai sukses", "end")
arrow(980, ys[7] + 22, 980, ys[14] - 22)

# note
parts.append(
    '<text x="740" y="1920" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#5d6f66">Predicate keputusan: D1 kosong, D2 lebih dari 4 jam, D3 jadwal tidak ditemukan, D4 masih ada slot, D5 beda lapangan/tanggal, D6 nonaktif, D7 tidak tersedia, D8 sudah dibooking, D9 slot pertama, D10 jam tidak berurutan.</text>'
)
parts.append(
    '<text x="740" y="1944" text-anchor="middle" font-family="Segoe UI, Arial" font-size="12" fill="#5d6f66">Cyclomatic complexity V(G) = 10 + 1 = 11. Node 13 kembali ke D4 sampai seluruh slot selesai dicek.</text>'
)

parts.append("</svg>")
OUT.write_text("\n".join(parts), encoding="utf-8")
print(OUT)
