import openpyxl
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.utils import get_column_letter

# Create workbook
wb = openpyxl.Workbook()

# Sheet 1: Invoices
ws_invoices = wb.active
ws_invoices.title = "Invoices"

# Sheet 2: Invoice_Items
ws_items = wb.create_sheet(title="Invoice_Items")

# Headers setup
headers_invoices = [
    "Invoice ID", "Invoice Number", "Supplier / Store Name", "Invoice Date", 
    "Total Items", "Total Amount (Rp)", "Payment Method", "Cashier", "Source Image"
]

headers_items = [
    "Item ID", "Invoice ID", "Invoice Number", "Supplier Name", 
    "Item Name", "Qty", "Unit", "Unit Price (Rp)", "Discount (Rp)", "Subtotal (Rp)"
]

# Write headers
ws_invoices.append(headers_invoices)
ws_items.append(headers_items)

# Complete Invoice & Items Data
invoices_data = []
items_data = []

inv_counter = 1
item_counter = 1

def add_invoice(inv_num, supplier, date, total_amount, payment, cashier, image_name, items):
    global inv_counter, item_counter
    inv_id = f"INV-{inv_counter:03d}"
    
    total_items = len(items)
    invoices_data.append([
        inv_id, inv_num or "-", supplier, date or "-", total_items, total_amount, payment, cashier or "-", image_name
    ])
    
    for item in items:
        item_id = f"ITM-{item_counter:04d}"
        # item: (name, qty, unit, unit_price, discount, subtotal)
        name, qty, unit, unit_price, discount, subtotal = item
        items_data.append([
            item_id, inv_id, inv_num or "-", supplier, name, qty, unit, unit_price, discount, subtotal
        ])
        item_counter += 1
        
    inv_counter += 1

# -------------------------------------------------------------
# IMAGE (81).jpg
# -------------------------------------------------------------
# Inv 1
add_invoice("T2607210148", "CV. Mitra Buana", "2026-07-21 11:03", 765700, "CASH", "yulia", "Image (81).jpg", [
    ("JISAMSOE KRETEK 12", 2, "PCS", 19500, 0, 39000),
    ("DJARUM COKLAT 12", 1, "PCS", 82500, 0, 82500),
    ("GARAM FILTER 12", 2, "PCS", 26000, 0, 52000),
    ("SAMPOERNA MILD MERAH 16", 3, "PCS", 35400, 0, 106200),
    ("JARUM SUPER 12", 1, "PCS", 115000, 0, 115000),
    ("TEH GELAS", 1, "KRT", 19500, 0, 19500),
    ("SOSIS SO NICE PLES", 2, "PLES", 18900, 0, 37800),
    ("NIVEA DEO LOTION SACHET 9 ML", 2, "PCS12", 15000, 0, 30000),
    ("POSH DEO LOTION SAK 11 GR", 1, "LSN", 16800, 0, 16800),
    ("TEH SOSRO 350 ML BTL (1 KRT=12 PCS)", 1, "PCS", 22600, 0, 22600),
    ("ABC KECAP MEJA 135 ML", 1, "BD3", 20500, 0, 20500),
    ("INDOMIE SPESIAL", 1, "BD3", 28200, 0, 28200),
    ("SUKSESS MIE AYAM BAWANG", 1, "PCS", 20700, 0, 20700),
    ("SUKSESS MIE KECAP", 1, "PES6", 22000, 0, 22000),
    ("GAF TISSUE 360 (1 KRT=60 PCS)", 1, "PCS3", 18300, 0, 18300),
    ("ROHTO COOL 8 GR JUAL RP 500", 6, "BTL", 4650, 0, 27900),
    ("LILIN SUPER NAGA JUMBO N-5", 2, "PAK", 9600, 0, 19200),
    ("MAMA LIME 58 G REFIL", 2, "BD6", 4950, 0, 9900),
    ("GIV SABUN CAIR 60 ML RF", 1, "PCS6", 12800, 0, 12800),
    ("JAZY MILD 16", 3, "PCS", 21600, 0, 64800)
])

# Inv 2
add_invoice("T2606220036", "CV. Mitra Buana", "2026-05-22 08:37", 410300, "CASH", "dinda", "Image (81).jpg", [
    ("LARUTAN BADAK 200 ML BOTOL", 1, "LSN", 39300, 0, 39300),
    ("GOOD TIME CHOCOCHIPS RP 2000", 1, "PAK", 18700, 0, 18700),
    ("RITZ CREAKER CHEESE PAK 27 GR", 1, "PAK", 19800, 0, 19800),
    ("BONTEH TEH TARIK SAK 25 G", 1, "LBR", 19300, 0, 19300),
    ("BONTEH MATCHA SAK 25 GR", 1, "LBR", 19000, 0, 19000),
    ("DILAN CREAM BISKUIT BOX", 1, "BOX", 20600, 0, 20600),
    ("GULA SERIBU BINTANG 220 GR", 1, "PCS6", 29100, 0, 29100),
    ("LADAKU SAK (1PK=6LSN)", 1, "PAK", 57300, 0, 57300),
    ("INDOCAFE KOPI MIX LBR", 3, "LBR", 16300, 0, 48900),
    ("SUNLIGHT CAIR 92 G RF (RP 2000)", 1, "PCS3", 5000, 0, 5000),
    ("INDOMIE SOTO", 1, "BD10", 28000, 0, 28000),
    ("NUVO SABUN CAIR 60 G RF", 1, "BD6", 12800, 0, 12800),
    ("ZZY KRETEK", 1, "PCS5", 43500, 0, 43500),
    ("JARUM COKLAT 12", 3, "PCS", 16500, 0, 49500)
])

# Inv 3
add_invoice("-", "Toko Jembar", "2026-06-08 15:17:10", 31000, "CASH", "-", "Image (81).jpg", [
    ("Semut 20", 2, "PCS", 6000, 0, 12000),
    ("Semut 24", 2, "PCS", 6000, 0, 12000),
    ("Cup Plastik AMDK", 1, "PCS", 7000, 0, 7000)
])

# Inv 4
add_invoice("-", "Toko Jembar", "2026-06-25 14:13:43", 23000, "CASH", "Firman", "Image (81).jpg", [
    ("PE piala 10x25 250 gram", 1, "PCS", 10000, 0, 10000),
    ("PE piala 12x30 250 gram", 1, "PCS", 10000, 0, 10000),
    ("Semut 15", 1, "PCS", 3000, 0, 3000)
])

# Inv 5
add_invoice("Struk 35211492", "Dewi Sri Mart / Lukal Murah", "2026-06-01 11:23", 325000, "TUNAI", "-", "Image (81).jpg", [
    ("LOKAL MURAH", 25, "PCS", 13000, 0, 325000)
])

# -------------------------------------------------------------
# IMAGE (82).jpg
# -------------------------------------------------------------
# Inv 6
add_invoice("219904", "TSK Stationary", "2026-05-04 18:45", 262300, "CASH", "ICA", "Image (82).jpg", [
    ("650525/SETIP 'JK' ER-105-30 HTM", 1, "PCS", 2000, 0, 2000),
    ("660260/SLE 'KK' SP-82 @12", 1, "PCS", 4000, 0, 4000),
    ("140324/BUSA UANG BF 'GLORY'", 1, "PCS", 7000, 0, 7000),
    ("550214/CUTER JKCU-0508 @24", 1, "PCS", 7000, 0, 7000),
    ("200443/BP STOR AE-7 R BLACK 0.5 ECER", 2, "PCS", 2400, 0, 4800),
    ("710375/GELP KK T-100 0.5 HT", 1, "PCS", 2500, 0, 2500),
    ("701015/SPIDOL SNN PER [AG-12] HT", 1, "PCS", 5000, 0, 5000),
    ("300437/GUNT 'JK' SS-16 [LOS]", 1, "PCS", 7000, 0, 7000),
    ("430163/LABEL JK LB-2RL(12X21MM)1BRS", 1, "PCS", 25000, 0, 25000),
    ("430200/MSN LBL 'JK' MX-5500M-8D", 1, "PCS", 50000, 0, 50000),
    ("231762/CAL JK CC-30", 1, "PCS", 83000, 0, 83000),
    ("670230/BAK JOYKO NO.0 [PL] -24-", 1, "PCS", 8000, 0, 8000),
    ("760118/TINTA STP JK SP-14 MERAH", 1, "PCS", 8000, 0, 8000),
    ("670065/STEMPEL LUNAS 'JK' S-68 -12-", 1, "PCS", 13000, 0, 13000),
    ("600507/PSL BESCO 2B BC-8000 HJ LSN", 1, "PCS", 6000, 0, 6000),
    ("275204/DESK SET JK DS-17", 1, "PCS", 13500, 0, 13500),
    ("520211/NOTA 5X2 PLY KCL KY @240", 2, "PCS", 3000, 0, 6000),
    ("160107/QUARTO SUKHOI HQ 100S", 1, "PCS", 9500, 0, 9500)
])

# Inv 7
add_invoice("T2605110181", "CV. Mitra Buana", "2026-05-11 11:58", 575900, "CASH", "-", "Image (82).jpg", [
    ("DJARUM BINTANG 12", 2, "PCS", 23200, 0, 46400),
    ("GARAM SIGNATURE COKLAT FILTER", 2, "PCS", 26000, 0, 52000),
    ("GARAM SURYA 12", 2, "PCS", 26000, 0, 52000),
    ("JARUM SUPER 12", 2, "PCS", 23000, 0, 46000),
    ("JARUM 76 ANGET", 2, "PCS", 13800, 0, 27600),
    ("JARUM COKLAT 12", 2, "PCS", 16500, 0, 33000),
    ("SAMPOERNA MILD MERAH 16", 2, "PCS", 35400, 0, 70800),
    ("JISAMSOE KRETEK 12", 2, "PCS", 19300, 0, 38600),
    ("GARAM FILTER 12", 2, "PCS", 26000, 0, 52000),
    ("PARAMEK SAK", 46, "LBR5", 500, 0, 23000),
    ("OSKADON BIRU", 2, "LBR5", 9200, 0, 18400),
    ("BODREX", 1, "PCS", 25900, 0, 25900),
    ("OBP FLU", 2, "LBR5", 16000, 0, 32000),
    ("ANGIN MADU", 1, "BOX", 44400, 0, 44400),
    ("TOLAK ANGIN CAIR (1BOX=5PCS)", 1, "BOX", 13800, 0, 13800)
])

# Inv 8
add_invoice("36411AMY", "Dewi Sri Mart", "2026-06-01 11:11", 362500, "CASH", "-", "Image (82).jpg", [
    ("LOKAL SINGAPARNA", 25, "PCS", 14500, 0, 362500)
])

# -------------------------------------------------------------
# IMAGE (83).jpg
# -------------------------------------------------------------
# Inv 9
add_invoice("-", "Toko Bawang (Manual)", "2026-06-28", 435000, "CASH", "-", "Image (83).jpg", [
    ("Bawang M.", 5, "KG", 38000, 0, 190000),
    ("Ketumbar", 1, "BAL", 75000, 0, 75000),
    ("Pedes / Lada", 1, "KG", 170000, 0, 170000)
])

# Inv 10
add_invoice("-", "Toko Rempah (Manual)", "2026-05-04", 1378000, "CASH", "-", "Image (83).jpg", [
    ("B. Putih", 20, "KG", 25000, 0, 500000),
    ("B. Merah", 20, "KG", 29000, 0, 580000),
    ("Bombay", 1, "KG", 28000, 0, 28000),
    ("Minyak", 1, "DUS", 205000, 0, 205000),
    ("Gajah Terbang", 1, "BAL", 65000, 0, 65000)
])

# Inv 11
add_invoice("-", "Toko Bawang (Manual)", "2026-07-23", 315000, "CASH", "-", "Image (83).jpg", [
    ("B.m (Bawang Merah)", 5, "KG", 27000, 0, 135000),
    ("B.p (Bawang Putih)", 5, "KG", 29000, 0, 145000),
    ("Cikur / Kencur", 1, "KG", 35000, 0, 35000)
])

# Inv 12
add_invoice("-", "Toko Karung (Manual)", "-", 2045000, "CASH", "-", "Image (83).jpg", [
    ("Karung 13.5/13", 2, "KARUNG", 325000, 0, 650000),
    ("Karung 14.5/3-8", 3, "KARUNG", 345000, 0, 1035000),
    ("Karung 15/14.4", 1, "KARUNG", 360000, 0, 360000)
])

# -------------------------------------------------------------
# IMAGE (84).jpg
# -------------------------------------------------------------
# Inv 13
add_invoice("-", "Toko Sayur / Bawang", "2026-06-06", 228000, "CASH", "-", "Image (84).jpg", [
    ("B.m (Bawang Merah)", 3, "KG", 45000, 0, 135000),
    ("Bombay", 1.5, "KG", 28000, 0, 42000),
    ("Asam", 3, "PACK", 5000, 0, 15000),
    ("K. Safe", 1, "BAL", 36000, 0, 36000)
])

# Inv 14
add_invoice("-", "Toko Cikoneng (Kerabat Telur)", "2026-06-19", 367500, "CASH", "-", "Image (84).jpg", [
    ("Telur Ayam", 15, "KG", 24500, 0, 367500)
])

# Inv 15
add_invoice("FKT:0002160270", "PD. BUDIJANTO", "2026-07-09 10:52:53", 1095300, "CASH", "CSA8", "Image (84).jpg", [
    ("TERIGU DAHLIA 25KG", 1, "BAL", 184500, 0, 184500),
    ("GULA RAJA GULA 50KG", 1, "BAL", 825000, 0, 825000),
    ("BUMBU ATOM BULAN 7G", 3, "PAK", 14600, 0, 43800),
    ("AIDA KECIL 25G", 2, "PAK", 21000, 0, 42000)
])

# Inv 16
add_invoice("FKT:0002160274", "PD. BUDIJANTO", "2026-07-09 10:57:53", 124000, "CASH", "CSA8", "Image (84).jpg", [
    ("SANTAN CAIR SASA 65G +GELAS", 1, "CTN", 124000, 0, 124000)
])

# Inv 17
add_invoice("5462", "DS GROSIR", "2026-06-05 16:18", 101000, "CASH", "-", "Image (84).jpg", [
    ("Saos Swan", 1, "BAL", 49000, 0, 49000),
    ("Saori Tiram", 2, "GANTUNG", 26000, 0, 52000)
])

# -------------------------------------------------------------
# IMAGE (85).jpg
# -------------------------------------------------------------
# Inv 18
add_invoice("JLBa26053155", "Toko Zilan", "2026-05-12 10:34:13", 43000, "TUNAI", "a", "Image (85).jpg", [
    ("FOAM MANGKOK MEGA", 1, "BAL", 43000, 0, 43000)
])

# Inv 19
add_invoice("940151", "Payeng Abadi", "2026-05-26 12:16", 1049100, "CASH", "ERI", "Image (85).jpg", [
    ("BAL TRIGU DAHLIA", 1, "BAL", 181500, 0, 181500),
    ("PAK JANAKA 12", 1, "PAK", 97200, 0, 97200),
    ("PAK ZZY KRETEK 12", 1, "PAK", 85500, 0, 85500),
    ("PAK JAZY (MERAH) FILTER12", 1, "PAK", 165200, 0, 165200),
    ("PAK JAZY MAX HITAM 12", 1, "PAK", 165200, 0, 165200),
    ("PAK ROKOK BHUMI 12 BTG", 1, "PAK", 88600, 0, 88600),
    ("PAK ROTAMA KUNING", 1, "PAK", 79700, 0, 79700),
    ("PAK CAMEL PURPLE 12BTG", 1, "PAK", 186200, 0, 186200)
])

# Inv 20
add_invoice("260501422", "SL PUTRA TOKO KELONTONGAN", "2026-05-09 15:51", 205000, "CASH", "Rifda A", "Image (85).jpg", [
    ("RAJA GULA", 1, "BAL", 67000, 0, 67000),
    ("ACI TROMPE", 5, "KG", 10000, 0, 50000),
    ("GULA MERAH GENI", 1, "BAL", 40000, 0, 40000),
    ("ROYCO AYAM", 1, "PACK", 24000, 0, 24000),
    ("ROYCO SAPI", 1, "PACK", 24000, 0, 24000)
])

# Inv 21
add_invoice("2026012695", "TOKO PLASTIK CEMERLANG", "2026-05-04", 70500, "CASH", "-", "Image (85).jpg", [
    ("PE 10x25", 0.75, "KG", 13500, 0, 40500),
    ("botol 15", 1, "PCS", 5000, 0, 5000),
    ("botol 24", 1, "PCS", 9000, 0, 9000),
    ("Bebek 20", 1, "PCS", 8000, 0, 8000),
    ("karet kuning", 1, "PCS", 8000, 0, 8000)
])

# Inv 22
add_invoice("-", "Toko Jembar", "2026-05-20 13:05:38", 36000, "CASH", "Rizki", "Image (85).jpg", [
    ("Politbag 60x100", 1, "PCS", 30000, 0, 30000),
    ("Semut 24", 1, "PCS", 6000, 0, 6000)
])

# Inv 23
add_invoice("-", "Toko Jembar", "2026-05-05 14:39:50", 64840, "CASH", "Rizki", "Image (85).jpg", [
    ("Capung 26", 1, "PCS", 16112, 0, 16112),
    ("Semut 30", 1, "PCS", 26468, 0, 26468),
    ("rice bowl 360 ml", 1, "PCS", 22260, 0, 22260)
])

# -------------------------------------------------------------
# IMAGE (86).jpg
# -------------------------------------------------------------
# Inv 24
add_invoice("T2605180131", "CV. Mitra Buana", "2026-05-18 11:01", 484500, "CASH", "novi", "Image (86).jpg", [
    ("INDOMIE GORENG", 1, "KRT", 114900, 0, 114900),
    ("ZZY KRETEK", 2, "PCS", 8700, 0, 17400),
    ("JANAKA 16", 2, "PCS", 12000, 0, 24000),
    ("JARUM COKLAT 12", 2, "PCS", 16500, 0, 33000),
    ("DAIA PK 46 GR BG/SFTN/PT(1LB=6PCS)", 1, "BD3", 14900, 0, 14900),
    ("WINGS BIRU 500 K", 3, "PCS", 2000, 0, 0),
    ("WINGS KMI 500 K KN/PT/LM/UG", 3, "PCS", 2000, 0, 6000),
    ("DAIA MB (SJ) 23 GR BG/SFTN/PT(1LB=6PCS)", 3, "LBR", 2900, 0, 8700),
    ("KLIN PEMBERSIH LANTAI 60 ML RF", 1, "BD6", 5400, 0, 5400),
    ("MAMA JERUK NIPIS 230 G (RP 4000)", 3, "PCS", 3100, 0, 9300),
    ("INDOMIE GORENG JUMBO", 6, "PCS", 4000, 0, 24000),
    ("BONCABE SAMBAL TABUR SAK (1 PK=2 LBR)", 1, "PAK", 18700, 0, 18700),
    ("GOOD DAY CHOCOCINO (1 KRT=12 LBR)", 1, "LBR3", 43200, 0, 43200),
    ("KAPAL API MIX", 1, "BD6", 98900, 0, 98900),
    ("BONTEH TEH TARIK SAK 25 G", 2, "LBR", 20100, 0, 40200),
    ("BONTEH MATCHA SAK 25 GR", 1, "LBR", 19900, 0, 19900)
])

# Inv 25
add_invoice("-", "Indis (Indo Digital Industri)", "2026-05-04", 126500, "CASH", "-", "Image (86).jpg", [
    ("Banner 5.5 x 1 Meter", 1, "PCS", 126500, 0, 126500)
])

# Inv 26
add_invoice("-", "Nota Minyak (Manual Ibu)", "2026-05-04", 595500, "CASH", "Joe Hong Bit", "Image (86).jpg", [
    ("25 Lg MB", 25, "PCS", 19850, 0, 496250),
    ("5 Lg MB", 5, "PCS", 19850, 0, 99250)
])

# Inv 27
add_invoice("-", "Toko Jembar", "2026-05-26 15:28:36", 20955, "CASH", "Firman", "Image (86).jpg", [
    ("Capung 24", 3, "PCS", 6985, 0, 20955)
])

# -------------------------------------------------------------
# IMAGE (87).jpg
# -------------------------------------------------------------
# Inv 28
add_invoice("-", "Nota Minuman / UHT (Manual)", "2026-03-09", 897600, "CASH", "-", "Image (87).jpg", [
    ("UHT B", 16, "PCS", 7000, 0, 112000),
    ("Oatmilk", 4, "PCS", 7000, 0, 28000),
    ("Bikes", 7, "PCS", 8000, 0, 56000),
    ("Sos", 12, "PCS", 7500, 0, 90000),
    ("Sticks", 25, "PCS", 2400, 0, 60000),
    ("UHT U", 2, "PCS", 28000, 0, 56000),
    ("Cube", 2, "PCS", 9600, 0, 19200),
    ("Azery", 1, "PCS", 7500, 0, 7500),
    ("Yangou", 1, "PCS", 7500, 0, 7500),
    ("Hothit", 1, "PCS", 8500, 0, 8500),
    ("Tek-kau", 1, "PCS", 4000, 0, 4000)
])

# Inv 29
add_invoice("-", "Toko Cikoneng (Kerabat Telur)", "2026-06-28", 705000, "CASH", "-", "Image (87).jpg", [
    ("Telur Ayam", 30, "KG", 23500, 0, 705000)
])

# Inv 30
add_invoice("Z.2026-0512-633", "PT. MAKMUR SUKSES ABADI BERSAMA INDONESIA", "2026-05-12", 1079800, "CASH", "Eryy", "Image (87).jpg", [
    ("AICE AICE CRISPY BALLS COOKIES", 1, "BOX", 118500, 0, 118500),
    ("AICE Aice Semangka", 1, "BOX", 77500, 0, 77500),
    ("AICE AICE Nanas", 1, "BOX", 77500, 0, 77500),
    ("AICE AICE Miki Miki", 1, "BOX", 96000, 0, 96000),
    ("AICE AICE Sweet Corn", 1, "BOX", 96000, 0, 96000),
    ("AICE AICE MOCHI Vanilla", 1, "BOX", 92500, 0, 92500),
    ("AICE Aice Choco Malt Stick", 1, "BOX", 80000, 0, 80000),
    ("AICE AICE Strawbery Crispy 40", 1, "BOX", 126400, 0, 126400),
    ("AICE AICE Taro Crispy", 1, "BOX", 126400, 0, 126400),
    ("AICE AICE Sundae Choclate Cup", 1, "BOX", 97000, 0, 97000),
    ("AICE AICE 2 Colors Choclate St", 1, "BOX", 92000, 0, 92000)
])

# -------------------------------------------------------------
# IMAGE (88).jpg & IMAGE (89).jpg (FATARINDO CEMERLANG Multi-page)
# -------------------------------------------------------------
# Inv 31
add_invoice("7302970SIV-2629462", "FATARINDO CEMERLANG (Coca-Cola)", "2026-04-29", 769872, "Tunai", "ASEP KUSMAWAN", "Image (88).jpg / Image (89).jpg", [
    ("970500 300 PET X12 NUTRIBOOST STBRY", 1, "CS", 66700, 1334, 65366),
    ("970499 300 PET X12 NUTRIBOOST ORG", 1, "CS", 66700, 1334, 65366),
    ("970306 1.5 PET X12 ADES", 1, "CS", 62601, 15601, 47000),
    ("971176 500 PET X12 FRESTEA APPLE LEMONGRASS", 1, "CS", 60600, 1212, 59388),
    ("971205 350 PET X12 FRESTEA JASMINE LYCHEE HONEY", 1, "CS", 38400, 768, 37632),
    ("970293 600 PET X24 ADES", 1, "CS", 59600, 14600, 45000),
    ("971208 350 PET X12 FRESTEA GREEN HONEY MINT NEW", 1, "CS", 38400, 768, 37632),
    ("970929 300 PET X12 MMP ORG RELAUNCH", 1, "CS", 55600, 1112, 54488),
    ("971028 250 PET X12 SPRITE CLR ASSP", 1, "CS", 32300, 300, 32000),
    ("971040 390 PET X12 FANTA ORANGE VITC", 1, "CS", 49000, 3000, 46000),
    ("971007 250 PET X12 COCA-COLA ASSP", 1, "CS", 32300, 300, 32000),
    ("970649 390 PET X12 FANTA STBRY", 1, "CS", 49000, 3000, 46000),
    ("970664 250 PET X12 FANTA SODAWATER", 1, "CS", 32300, 300, 32000),
    ("971024 390 PET X12 SPRITE", 1, "CS", 49000, 3000, 46000),
    ("971009 250 PET X12 FANTA STBR ASSP", 1, "CS", 32300, 300, 32000),
    ("970623 390 PET X12 FANTA GRAPE", 1, "CS", 49000, 3000, 46000),
    ("970648 390 PET X12 COCA-COLA", 1, "CS", 49000, 3000, 46000)
])

# -------------------------------------------------------------
# IMAGE (89).jpg (Bottom Invoices)
# -------------------------------------------------------------
# Inv 32
add_invoice("-", "Toko Minyak Kita (Manual)", "2026-05-26", 240000, "CASH", "-", "Image (89).jpg", [
    ("M. kita 1L", 1, "DUS", 240000, 0, 240000)
])

# Inv 33
add_invoice("230726018/F", "MATAHARI PAGI II", "2026-07-23", 144500, "CASH", "-", "Image (89).jpg", [
    ("kerupuk-MP BAWANG @2KG", 1, "BAL", 35000, 0, 35000),
    ("kerupuk-MP KUNING @2KG", 1, "BAL", 35000, 0, 35000),
    ("mie-MIE IKAT BULAN", 1, "IKAT", 21000, 0, 21000),
    ("macaroni-DS HIJAU", 1, "KG", 18500, 0, 18500),
    ("kerupuk-MP PUTIH @2KG", 1, "BAL", 35000, 0, 35000)
])

# -------------------------------------------------------------
# IMAGE (90).jpg
# -------------------------------------------------------------
# Inv 34
add_invoice("230726019/F", "MATAHARI PAGI II", "2026-07-23", 120000, "CASH", "-", "Image (90).jpg", [
    ("kerupuk-LIDAH JUMBO TEBEL", 1, "BAL", 120000, 0, 120000)
])

# Inv 35
add_invoice("-", "Toko Plastik Jembar", "2026-05-12", 18000, "CASH", "-", "Image (90).jpg", [
    ("Plastik 7x10", 1, "PACK", 8000, 0, 8000),
    ("Plastik 10x15", 1, "PACK", 13000, 0, 13000),
    ("Sendok Plastik", 1, "PACK", 7000, 0, 7000)
])

# Inv 36
add_invoice("-", "Toko Bawang (Manual)", "2026-07-09", 175000, "CASH", "-", "Image (90).jpg", [
    ("B.m (Bawang Merah)", 5, "KG", 35000, 0, 175000)
])

# -------------------------------------------------------------
# IMAGE (91).jpg
# -------------------------------------------------------------
# Inv 37
add_invoice("T2607060167", "CV. Mitra Buana", "2026-07-06 12:23", 1265200, "CASH", "rika", "Image (91).jpg", [
    ("JAZY MAX 12", 1, "SLOP", 165800, 0, 165800),
    ("BHUMI KRETEK 12", 1, "SLOP", 89200, 0, 89200),
    ("JARUM COKLAT 12", 3, "PCS", 16500, 0, 49500),
    ("SAMPOERNA MILD MERAH 16", 3, "PCS", 35400, 0, 106200),
    ("ZZY KRETEK", 3, "PCS", 8900, 0, 26700),
    ("SAKURA MI SEBLAK", 1, "KRT", 64600, 0, 64600),
    ("SAKURA MI GORENG", 1, "KRT", 66500, 0, 66500),
    ("GURIBEE SNACK 18 GR (1KRT=4LBR)", 1, "LBR", 16500, 0, 16500),
    ("FRENCH FRIES 15 GR (RP 2000)", 1, "LBR", 17800, 0, 17800),
    ("PROCHIZ CHEESE SNACK 16 GR", 1, "LBR", 16100, 0, 16100),
    ("LARUTAN BADAK 200 ML BOTOL", 1, "LSN", 39300, 0, 39300),
    ("MAMA JERUK NIPIS 610 G", 1, "BD6", 49900, 0, 49900),
    ("ROSINA GULA 200 GR", 1, "PCS6", 26200, 0, 26200),
    ("GOOD DAY FREZE", 1, "BD3", 68700, 0, 68700),
    ("TORABIKA CREAMY LATTE (1LBR=10PC)", 1, "LBR", 16300, 0, 16300),
    ("DRINK BENG BENG SAK 27 GR(1KRT=12LBR)", 1, "LBR3", 21500, 0, 21500),
    ("GOOD DAY KOREAN BUTTERSCOTCH", 1, "LBR3", 43200, 0, 43200),
    ("TOP KOPI GULA AREN", 1, "LBR", 16900, 0, 16900),
    ("INDOMIE GR AYAM GEPREK", 1, "PCS10", 29500, 0, 29500),
    ("INDOMIE KARI AYAM", 1, "BD10", 29800, 0, 29800),
    ("INDOMIE GORENG", 1, "BD10", 29300, 0, 29300),
    ("SUKSESS MIE 3R RENDANG", 3, "PCS", 3700, 0, 11100),
    ("LUWAK TARIK MALAKA (1 LBR=10 PCS)", 1, "LBR", 15800, 0, 15800),
    ("DANCOW INSTAN SAK(1LB=10PCS)", 1, "LBR", 36100, 0, 36100),
    ("NICE TISSUE 360'S (1 KRT=60 PCS)", 1, "PCS6", 35100, 0, 35100),
    ("SUN KARA KOTAK 110 ML(1KRT=24 PCS)", 1, "PCS6", 32100, 0, 32100),
    ("BENDERA KRIMER KALENG", 3, "PCS", 11600, 0, 34800),
    ("BENDERA COKLAT KALENG", 1, "BD3", 35100, 0, 35100),
    ("GOLDA LATTE 200 ML BOTOL", 2, "PCS6", 17450, 0, 34900),
    ("SASA 500 S (1PK=30PCS)", 1, "PAK3", 40700, 0, 40700)
])

# -------------------------------------------------------------
# IMAGE (92).jpg
# -------------------------------------------------------------
# Inv 38
add_invoice("T2605060217", "CV. Mitra Buana", "2026-05-06 13:29", 447768, "CASH", "ika", "Image (92).jpg", [
    ("MAX TEA LEMON", 1, "LBR", 13800, 0, 13800),
    ("SUN SAK CPR (1 LB=8PCS)", 1, "LBR", 10700, 0, 10700),
    ("DANCOW INSTAN SAK (1LB=10PCS)", 1, "LBR", 36100, 0, 36100),
    ("ANGET SARI SUSU JAHE (1 BAL=5 LBR)", 1, "LBR", 11200, 0, 11200),
    ("POP MIE KECIL AB/BASO/SOTO (ISI 12 PCS)", 3, "PCS", 3200, 0, 9600),
    ("AMH JAHE MERAH ORIGINAL", 1, "LBR", 8900, 0, 8900),
    ("NICE TISSUE 360'S (1 KRT=60 PCS)", 1, "PCS3", 17900, 0, 17900),
    ("MIE TELUR 3 AYAM KECIL RP 2500", 1, "PCS3", 6400, 0, 6400),
    ("DAPUR KITA SANTAN BUBUK 11 GR", 2, "LBR", 8400, 0, 16800),
    ("RECIPES SAK 15 GR (1LBR=10PCS)", 1, "LBR", 9200, 0, 9200),
    ("TEA JUS SAK", 4, "LBR", 3167, 0, 12668),
    ("SIMAS PALMIA 200 GR", 1, "BD6", 37800, 0, 37800),
    ("SIDO MUNCUL SUSU JAHE", 1, "LBR", 16100, 0, 16100),
    ("DESAKU KUNYIT BUBUK 5 GR", 1, "LBR", 10100, 0, 10100),
    ("AMH JAHE MERAH SUSU 21 G", 1, "LBR", 9700, 0, 9700),
    ("ROSINA SANTAN BUBUK 12 GR", 1, "LBR", 8400, 0, 8400),
    ("CHOCOLATOS DRINK CREAMY SAK 27 GR", 1, "LBR", 19500, 0, 19500),
    ("POP ICE", 4, "LBR", 11300, 0, 45200),
    ("YUPI LITTLE STAR", 1, "PAK", 10100, 0, 10100),
    ("MILO MANGKOK 30 GR", 1, "PCS", 8100, 0, 8100),
    ("SUSEMI SABUT SPON", 1, "LSN", 16500, 0, 16500),
    ("SUN KARA KERUCUT 65 ML (1 KRT=36 PCS)", 3, "PCS", 4900, 0, 14700),
    ("NUTRISARI JERUK PERAS SAK", 2, "LBR", 13000, 0, 26000),
    ("NUTRISARI SAK FLORIDA ORANGE", 1, "LBR", 12500, 0, 12500),
    ("CHOCOLATOS DRINK DARK SAK 28 GR", 1, "LBR", 19500, 0, 19500),
    ("CHOCOLATOS DRINK MATCHA SAK 26 GR", 1, "LBR", 19900, 0, 19900),
    ("MILO SAK 22 GR", 1, "LBR", 18900, 0, 18900),
    ("SUSEMI SABUT STAINLESS HANGER", 1, "PCS", 1500, 0, 1500)
])

# -------------------------------------------------------------
# IMAGE (93).jpg
# -------------------------------------------------------------
# Inv 39
add_invoice("T2607130158", "CV. Mitra Buana", "2026-07-13 11:42", 1268300, "CASH", "rika", "Image (93).jpg", [
    ("JARUM SUPER 12", 5, "PCS", 23000, 0, 115000),
    ("BHUMI KRETEK 12", 5, "PCS", 9040, 0, 45200),
    ("ZZY KRETEK", 5, "PCS", 8900, 0, 44500),
    ("JARUM 76 APEL 12", 3, "PCS", 14600, 0, 43800),
    ("FORTUNE 1 LT REFIL", 1, "KRT", 255900, 0, 255900),
    ("SANIA 1 LITER REFIL", 1, "KRT", 257100, 0, 257100),
    ("GOOD TIME CHOCOCHIPS (RP 2000)", 2, "PAK", 18700, 0, 37400),
    ("GOOD TIME MINI BOX 18 GR", 1, "BOX", 19200, 0, 19200),
    ("GOOD TIME CHOCOCHIPS (RP 1000)", 1, "PAK", 9400, 0, 9400),
    ("SIMAS PALMIA 200 GR", 1, "BD6", 36800, 0, 36800),
    ("BONCABE SAMBAL TABUR SAK (1 PK=2 LBR)", 1, "PAK", 18700, 0, 18700),
    ("ROYCO CPR 8 GR JUAL RP 500", 1, "LSN6", 27900, 0, 27900),
    ("EKONOMI 500 K KN/PT/LM/UG", 1, "BD5", 9200, 0, 9200),
    ("SUNLIGHT CAIR 92 G RF (RP 2000)", 1, "PCS3", 5000, 0, 5000),
    ("MAMA JERUK NIPIS 107 G RP 2000", 1, "PCS3", 5200, 0, 5200),
    ("EKONOMI 350 K KN/PT/LM", 1, "BD10", 8600, 0, 8600),
    ("DESAKU KUNYIT BUBUK 5 GR", 1, "LBR3", 29300, 0, 29300),
    ("ABC KECAP 62 G REFIL", 1, "BD6", 9500, 0, 9500),
    ("CLOSE UP EKONOMI 65 GR", 1, "BD3", 20100, 0, 20100),
    ("GOOD DAY CAPUCINO", 3, "LBR", 20500, 0, 61500),
    ("INDOMIE BAWANG", 1, "BD10", 27900, 0, 27900),
    ("GOOD DAY MOCACINO (1 KRT=12 LBR)", 1, "LBR6", 83300, 0, 83300),
    ("KAPAL API MIX", 1, "BD6", 97800, 0, 97800)
])

# -------------------------------------------------------------
# IMAGE (94).jpg
# -------------------------------------------------------------
# Inv 40
add_invoice("T2606300184", "CV. Mitra Buana", "2026-06-30 12:32", 1383000, "CASH", "yulia", "Image (94).jpg", [
    ("RESTO 250 ML BTL", 1, "KRT", 294600, 0, 294600),
    ("FITRI MINYAK GR 200 ML BOTOL", 1, "KRT", 119100, 0, 119100),
    ("SANIA 1 LITER REFIL", 1, "KRT", 257100, 0, 257100),
    ("LARUTAN BADAK 200 ML BOTOL", 1, "BD6", 20000, 0, 20000),
    ("GOLDA LATTE 200 ML BOTOL", 1, "PCS6", 17800, 0, 17800),
    ("SIMAS PALMIA 200 GR", 1, "BD3", 18700, 0, 18700),
    ("TESA TISSUE TRAVEL PACK TP-11 50'S", 1, "BD5", 8100, 0, 8100),
    ("KAPAL API MIX", 1, "BD3", 49200, 0, 49200),
    ("INDOCAFE KOPI MIX LBR", 3, "LBR", 16300, 0, 48900),
    ("GOOD DAY CARREBIAN (1 KRT=12 LBR)", 1, "LBR3", 43200, 0, 43200),
    ("TOP KOPI GULA AREN", 1, "LBR3", 50500, 0, 50500),
    ("MAX TEA TARIK (1 BAL=5 LBR)", 1, "LBR", 22300, 0, 22300),
    ("SAKURA MI GORENG", 1, "PCS10", 17100, 0, 17100),
    ("KODOMO PASTA GIGI", 1, "BD3", 15800, 0, 15800),
    ("CIPTADENT EKO 75 GR (NETTO)", 1, "BD6", 16700, 0, 16700),
    ("MAKARIZO COND SHAMPO SAK", 2, "PAK", 9400, 0, 18800),
    ("PANTENE SAK CPR (1KRT=45PAK)", 1, "PAK3", 24800, 0, 24800),
    ("MAMA LIME 58 G REFIL", 1, "BD6", 5300, 0, 5300),
    ("SEDAAP KECAP REFIL 250 G", 1, "BD3", 21300, 0, 21300),
    ("ABC KECAP 250 G REFIL", 1, "BD3", 21200, 0, 21200),
    ("ZZY KRETEK", 1, "SLOP", 87800, 0, 87800),
    ("MAGNUM FILTER 12", 2, "PCS", 26600, 0, 53200),
    ("SAMPOERNA MILD MERAH 16", 2, "PCS", 35400, 0, 70800),
    ("LANG KAYU PUTIH NO.4 15 ML", 3, "PCS", 6300, 0, 18900),
    ("JARUM COKLAT 12", 2, "PCS", 16500, 0, 33000),
    ("JARUM 76 APEL 12", 2, "PCS", 14400, 0, 28800)
])

# -------------------------------------------------------------
# IMAGE (95).jpg
# -------------------------------------------------------------
# Inv 41
add_invoice("T2605040186", "CV. Mitra Buana", "2026-05-04 12:29", 18800, "CASH", "rika", "Image (95).jpg", [
    ("AIR CUP GELAS", 1, "KRT", 18800, 0, 18800)
])

# -------------------------------------------------------------
# IMAGE (96), (97), (98).jpg (CV. Mitra Buana Multi-page)
# -------------------------------------------------------------
# Inv 42
add_invoice("T2605040184", "CV. Mitra Buana", "2026-05-04 12:28", 983700, "CASH", "rika", "Image (96/97/98).jpg", [
    ("ABC TERASI SAK 3,8 GR (36X20 S)", 1, "PAK", 7100, 0, 7100),
    ("MANISKU GULA PASIR SAK", 1, "LBR", 8100, 0, 8100),
    ("LAURIER RELAX NIGHT SAK ISI 2(1LBR=12PC)", 1, "LBR", 23200, 0, 23200),
    ("MIE GELAS SAK 26 G RP.1000", 1, "LBR", 8500, 0, 8500),
    ("SAKURA MI SEBLAK", 1, "PCS10", 16700, 0, 16700),
    ("SAKURA MI GORENG", 1, "PCS10", 17100, 0, 17100),
    ("MIE INTERMI", 1, "PCS10", 12200, 0, 12200),
    ("SASA 500 S (1PK=30PCS)", 1, "PAK", 13900, 0, 13900),
    ("KOKO KRUNCH CHOCO RING SAK", 1, "LBR", 17500, 0, 17500),
    ("FRENCH FRIES JUAL RP 2000", 1, "LBR", 18200, 0, 18200),
    ("CHIKI BALLS 16 GR RP 2000", 1, "LBR", 16700, 0, 16700),
    ("PROTEX MAXI WING SAK(1LB=10PCS)", 1, "LBR", 5000, 0, 5000),
    ("PROTEX MAXI SAK PINK (1LB=10PCS)", 1, "LBR", 4200, 0, 4200),
    ("PROTEX COMFORT NIGHT SAK 35 CM", 1, "LBR", 8600, 0, 8600),
    ("BANGO KECAP K 77 G REFIL", 3, "PCS", 2500, 0, 7500),
    ("LILIN NAGA KECIL (PARAFIN)", 1, "PAK", 8600, 0, 8600),
    ("LILIN SUPER NAGA JUMBO I...", 1, "PAK", 8600, 0, 8600),
    ("KRESEK DELTA 15 HITAM", 1, "BKS", 3400, 0, 3400),
    ("LUWAK WHITE KOFFIE (1 KRT=12 LBR)", 1, "LBR", 15000, 0, 15000),
    ("ABC SUSU (1LB=10PCS)", 1, "LBR", 16800, 0, 16800),
    ("INDOCAFE KOPI MIX LBR", 1, "LBR", 15200, 0, 15200),
    ("GOOD DAY FREZE", 1, "LBR", 23200, 0, 23200),
    ("GOOD DAY MOCACINO (1 KRT=12 LBR)", 1, "LBR", 14300, 0, 14300),
    ("KOPI GADJAH SPECIAL MIX", 1, "LBR", 14400, 0, 14400),
    ("KAPAL API 30 LBR", 1, "PAK", 43400, 0, 43400),
    ("KAPAL API MIX", 1, "BD3", 49000, 0, 49000),
    ("KOPI TUBRUK GADJAH", 1, "LBR", 14400, 0, 14400),
    ("GOOD DAY CAPUCINO", 1, "LBR", 20500, 0, 20500),
    ("SWEETY FIT PANTS L SAK (NETTO)", 1, "LBR", 8900, 0, 8900),
    ("SWEETY FIT PANTS XXL SAK (1LBR=6PCS)", 1, "LBR", 15700, 0, 15700),
    ("SWEETY FIT PANTS M SAK (NETTO)", 1, "LBR", 8900, 0, 8900),
    ("SWEETY FIT PANTS S SAK (1LB=6 PCS)", 1, "LBR", 9200, 0, 9200),
    ("SWEETY FIT PANTS XL SAK (NETTO)", 1, "LBR", 10800, 0, 10800),
    ("TEH SOSRO CELUP 15'S", 2, "BD5", 14200, 0, 28400),
    ("LADAKU SAK (1PK=6LSN)", 4, "LSN", 9900, 0, 39600),
    ("INDOFOOD SAMBAL 140ML PDS/EXT.PDS", 1, "PCS3", 18400, 0, 18400),
    ("INDOFOOD KECAP MEJA", 1, "BD3", 21300, 0, 21300),
    ("DIXI CUKA 100 ML", 1, "PCS3", 10800, 0, 10800),
    ("INDOFOOD RACIK SAYUR LODEH (1 LBR=10 PCS)", 1, "LBR", 16600, 0, 16600),
    ("INDOFOOD RACIK TEMPE (1 LBR=10 PCS)", 1, "LBR", 16600, 0, 16600),
    ("INDOFOOD RACIK AYAM GR (1 LBR=10 PCS)", 1, "LBR", 16600, 0, 16600),
    ("INDOFOOD RACIK SAYUR SOP (1 LBR=10 PCS)", 1, "LBR", 16600, 0, 16600),
    ("SEDAP KECAP SPESIAL 77 G NETTO", 1, "PCS3", 4000, 0, 4000),
    ("ABC KECAP 62 G REFIL", 4, "PCS", 1700, 0, 6800),
    ("ABC KECAP SAK 18 G (RP.500)", 1, "LBR", 4900, 0, 4900),
    ("ABC KECAP MEJA 135 ML", 1, "BD3", 20500, 0, 20500),
    ("TEH POCI KUNING KECIL", 1, "PAK", 30700, 0, 30700),
    ("PROCLIN PEMUTIH SAK", 1, "LSN", 5000, 0, 5000),
    ("BAYGON JUMBO DBD", 1, "PAK3", 11300, 0, 11300),
    ("TEH SOSRO CELUP SAK 4 S(1LBR=10 PCS)", 1, "LBR", 8100, 0, 8100),
    ("ROYCO CPR 8 GR JUAL RP 500", 3, "LSN", 4700, 0, 14100),
    ("DAIA PK 46 GR BG/SFTN/PT(1LB=6PCS)", 1, "LBR", 5300, 0, 5300),
    ("KLIN LIQUID SAK 20 ML RP 500", 1, "PAK", 9800, 0, 9800),
    ("EKONOMI 350 K KN/PT/LM", 1, "BD10", 8600, 0, 8600),
    ("SUNLIGHT CAIR 92 G RF (RP 2000)", 1, "PCS6", 9500, 0, 9500),
    ("MAMA LEMON 58 ML REFIL", 1, "BD3", 3000, 0, 3000),
    ("MAMA LIME 58 ML REFIL", 1, "BD3", 3000, 0, 3000),
    ("KLIN ROYALE PARFUME SAK 15 ML RP 500", 2, "LSN", 4800, 0, 9600),
    ("POTABEE SAK 15 GR (1 LBR=10 PCS)", 1, "LBR", 16200, 0, 16200),
    ("CIPTADENT EKO 75 GR (NETTO)", 1, "BD3", 8700, 0, 8700),
    ("REJOICE RICH SAK (1KRT=45 PAK)", 1, "PAK", 8600, 0, 8600),
    ("ZINC SHAMPO SAK", 1, "PAK", 5200, 0, 5200),
    ("PANTENE SAK AK 10 GR(1 KRT=45 PAK)", 1, "PAK", 8600, 0, 8600),
    ("LIFEBUOY SABUN BATANG 60 GR", 1, "BD3", 8900, 0, 8900),
    ("LUX BATANG 70 GR", 1, "BD3", 11900, 0, 11900),
    ("POSH DEO LOTION SAK 11 GR", 1, "LSN", 16800, 0, 16800),
    ("RAPIKA SAK", 1, "LSN", 5200, 0, 5200),
    ("SOFFEL SAK 10 ML CAMPUR", 1, "LSN", 5500, 0, 5500),
    ("AUTAN CPR SAK", 1, "LSN", 5300, 0, 5300),
    ("BENDERA SAK PUTIH(1PK=6PCS)", 1, "PAK", 7900, 0, 7900),
    ("INDOMILK SAK COKLAT", 1, "PAK", 7500, 0, 7500),
    ("INDOMILK SAK PUTIH", 1, "PAK", 7500, 0, 7500),
    ("BENDERA SAK COKLAT(1PK=6PCS)", 1, "PAK", 7900, 0, 7900),
    ("GIV SABUN CAIR 60 ML RF", 1, "PCS6", 12800, 0, 12800),
    ("NUVO SABUN CAIR 60 ML RF", 1, "BD3", 6700, 0, 6700),
    ("HEAD SHOULDERS SAK (1 KRT=45 PAK)", 1, "PAK", 8600, 0, 8600)
])

# -------------------------------------------------------------
# IMAGE (99).jpg
# -------------------------------------------------------------
# Inv 43
add_invoice("POS:2106-0025", "LOTTE Grosir", "2026-05-01 14:54", 355860, "QRIS / CASH", "DIETAN SUHENDRA", "Image (99).jpg", [
    ("HAMPANG TEPUNG TERUGI 1KG", 1, "KG", 38900, 0, 38900),
    ("GOLDA COFFEE LATE 311 200 ML", 12, "BTL", 3000, 3000, 33000),
    ("JAKARI SIK SIK AYAM 120ML", 1, "BTL", 25500, 0, 25500),
    ("S SQUITY MINT 346 OCG", 1, "PCS", 7800, 0, 7800),
    ("MESTAK GARAM MEJA MURNI 500G", 1, "PCS", 8400, 0, 8400),
    ("INDOFOOD KECAP MANIS 275 ML", 1, "BTL", 15500, 0, 15500),
    ("INDOFOOD SAUS TOMAT 275 ML E", 1, "BTL", 11400, 0, 11400),
    ("SIMBA 4 SCT 200GR", 2, "PCS", 9600, 0, 19200),
    ("ACTIVE CLEAN PCS EA", 1, "PCS", 27500, 0, 27500),
    ("ALEMENC 10 MSG 250 G A", 1, "PCS", 13800, 0, 13800),
    ("KANBLER CHICKEN NUGGET CRISP", 1, "PCS", 43500, 0, 43500),
    ("SOKI AYAM HITAM 180G", 1, "PCS", 12500, 0, 12500),
    ("COBI L-MSL NASI GORENG PDS", 3, "PCS", 2300, 0, 6900),
    ("MASTER POTATO CRIPS ORI 85g", 1, "PCS", 15500, 0, 15500),
    ("MALIS INSTANT POP 64G", 1, "PCS", 13900, 0, 13900),
    ("TEAN MANIS GENG 115ML", 1, "PCS", 14500, 0, 14500),
    ("ABC CONDENSE COKLAT 343GR 108ml", 1, "PCS", 5000, 0, 5000),
    ("TOP KOPI TEH SOTO 350ML EA", 12, "BTL", 3700, 0, 44400),
    ("MINERAL 330ML", 1, "BTL", 1200, 0, 1200)
])

# -------------------------------------------------------------
# IMAGE (100) & IMAGE (101).jpg
# -------------------------------------------------------------
# Inv 44
add_invoice("T2606040234", "CV. Mitra Buana", "2026-06-04 13:45", 937150, "CASH", "rika", "Image (100/101).jpg", [
    ("GARAM FILTER 12", 2, "PCS", 26000, 0, 52000),
    ("JARUM SUPER 12", 2, "PCS", 23000, 0, 46000),
    ("MAGNUM FILTER 12", 2, "PCS", 26600, 0, 53200),
    ("ABC SUSU (1LB=10PCS)", 1, "BD3", 49300, 0, 49300),
    ("GOOD DAY MOCACINO (1 KRT=12 LBR)", 1, "LBR3", 42000, 0, 42000),
    ("LARUTAN BADAK 200 ML BOTOL", 1, "LSN", 39300, 0, 39300),
    ("ROSINA GULA 500 GR", 1, "PCS6", 62500, 0, 62500),
    ("DANCOW INSTAN SAK (1LB=10PCS)", 1, "LBR", 35700, 0, 35700),
    ("ROYCO CPR 8 GR JUAL RP 500", 1, "LSN6", 27900, 0, 27900),
    ("SASA 500 S (1PK=30PCS)", 1, "PAK", 13900, 0, 13900),
    ("ABC KECAP 62 G REFIL", 1, "BD6", 9500, 0, 9500),
    ("SINTI SAMBAL PECEL 100 GR", 1, "PCS12", 60300, 0, 60300),
    ("SASA 1/4 KG (250 GR)", 1, "BD3", 36500, 0, 36500),
    ("GULA SERIBU BINTANG 220 GR", 1, "PCS6", 29100, 0, 29100),
    ("POCKY BOX 12 GR JUAL RP 2000", 2, "BOX", 20200, 0, 40400),
    ("NUTRISARI JERUK PERAS SAK", 1, "BAL", 50800, 0, 50800),
    ("PROTEX NATURAL NIGHT WING SAK 30 CM", 1, "LBR", 7600, 0, 7600),
    ("PROTEX MAXI WING SAK(1LB=10PCS)", 3, "LBR", 4700, 0, 14100),
    ("SOFTEX DAUN SIRIH WING SAK 23 CM", 1, "LBR", 5200, 0, 5200),
    ("LAURIER SP MAXI SAK PINK (1 LBR=10 PCS)", 1, "BD3", 18300, 0, 18300),
    ("MAMA JERUK NIPIS 690 G", 1, "BD3", 25300, 0, 25300),
    ("MAMA LEMON 690 G", 1, "PCS3", 25300, 0, 25300),
    ("KLIN LIQUID SAK 20 ML RP 500", 1, "PAK3", 28500, 0, 28500),
    ("KLIN ROYALE PARFUME SAK 15 ML RP 500", 2, "BAL", 18300, 0, 36600),
    ("SUNLIGHT CAIR 92 G RF (RP 2000)", 1, "PCS6", 9300, 0, 9300),
    ("KRESEK APEL 26 HITAM", 2, "BKS", 14200, 0, 28400),
    ("KRESEK DELTA 15 HITAM", 8, "BKS", 3400, 0, 27200),
    ("SHINZUI CAIR RF 85 ML RP 5000", 1, "PCS3", 12900, 0, 12900),
    ("MAMA LIME 105 G RF", 1, "BD6", 9700, 0, 9700),
    ("REJOICE CONDITIONER SAK (1 KRT=42 PAK)", 1, "PAK", 9600, 0, 9600),
    ("NUVO SABUN BATANG (NETTO)", 15, "PCS", 2050, 0, 30750)
])

# -------------------------------------------------------------
# IMAGE (102) & IMAGE (103).jpg
# -------------------------------------------------------------
# Inv 45
add_invoice("T2607260212", "CV. Mitra Buana", "2026-07-26 12:51", 1297220, "CASH", "indri", "Image (102/103).jpg", [
    ("BHUMI KRETEK 12", 1, "SLOP", 89200, 0, 89200),
    ("JAZY MILD 16", 2, "PCS", 21800, 0, 43600),
    ("JAZY BOLD 20", 2, "PCS", 27200, 0, 54400),
    ("MAGNUM FILTER 12", 2, "PCS", 26600, 0, 53200),
    ("JARUM COKLAT 12", 2, "PCS", 16500, 0, 33000),
    ("JARUM 76 APEL 12", 2, "PCS", 14600, 0, 29200),
    ("EXTRA JOSS (1BX=5PCS)", 1, "PCS", 14100, 0, 14100),
    ("KUKU BIMA RASA ANGGUR", 1, "PCS", 6400, 0, 6400),
    ("CIPTADENT EKO 75 GR (NETTO)", 1, "LSN", 32800, 0, 32800),
    ("NUVO SABUN BATANG (NETTO)", 1, "BD6", 12600, 0, 12600),
    ("NUVO SABUN CAIR 60 G RF", 1, "BD6", 12800, 0, 12800),
    ("GIV SABUN CAIR 60 ML RF", 1, "PCS6", 12800, 0, 12800),
    ("INDOCAFE KOPI MIX LBR", 6, "LBR", 16120, 0, 96720),
    ("TEA JUS SAK", 1, "BAL", 18300, 0, 18300),
    ("ROMA SUPERSTAR BOX (1 BOX=24+2 PCS)", 1, "BOX", 20700, 0, 20700),
    ("GOOD TIME CHOCOCHIPS (RP 1000)", 2, "PAK", 9400, 0, 18800),
    ("ABC SAOS TOMAT MEJA 140 ML", 1, "BD3", 23600, 0, 23600),
    ("ABC SAMBAL MEJA 135 ML", 1, "BD3", 18200, 0, 18200),
    ("POSH DEO LOTION SAK 11 GR", 2, "LSN", 16800, 0, 33600),
    ("NIVEA DEO LOTION SACHET 9 ML", 2, "PCS12", 15000, 0, 30000),
    ("GO RIO RIO (RP 500)", 1, "PAK3", 27100, 0, 27100),
    ("ROMA MALKIST ABON SAK 21 GR (RP.1000)", 1, "LBR", 8900, 0, 8900),
    ("ROMA MALKIST SAK 21 GR (RP.1000)", 1, "LBR", 8900, 0, 8900),
    ("ROMA MALKIST KJ MANIS SAK 18 GR", 1, "PAK3", 25800, 0, 25800),
    ("ROMA MALKIST KOPYOR 25 GR (1 PAK=10 PC)", 1, "PAK", 8900, 0, 8900),
    ("LUWAK WHITE KOFFIE (1 KRT=12 LBR)", 1, "LBR3", 44100, 0, 44100),
    ("SIMBA CHOCO CHIPS SAK 6 GR (RP 500)", 1, "LBR3", 13400, 0, 13400),
    ("TOP KOPI GULA AREN", 1, "LBR6", 100300, 0, 100300),
    ("KOPI TUBRUK GADJAH", 1, "LBR3", 42300, 0, 42300),
    ("GOOD DAY CAPUCINO", 3, "LBR", 20500, 0, 61500),
    ("TORABIKA CREAMY LATTE (1LBR=10PC)", 1, "LBR3", 47900, 0, 47900),
    ("REJOICE RICH SAK (1KRT=45 PAK)", 1, "PAK3", 24800, 0, 24800),
    ("PANTENE SAK CPR (1KRT=45PAK)", 1, "PAK3", 24800, 0, 24800),
    ("MAX TEA TARIK (1 BAL=5 LBR)", 1, "LBR", 22300, 0, 22300),
    ("ABC SUSU (1LB=10PCS)", 1, "BD6", 98900, 0, 98900),
    ("GOOD DAY MOCACINO (1 KRT=12 LBR)", 1, "LBR6", 83300, 0, 83300)
])

# -------------------------------------------------------------
# IMAGE (104) & IMAGE (105).jpg
# -------------------------------------------------------------
# Inv 46
add_invoice("T2605230228", "CV. Mitra Buana", "2026-05-23", 1412100, "CASH", "dinda", "Image (104/105).jpg", [
    ("JARUM COKLAT 12", 2, "PCS", 16500, 0, 33000),
    ("SAMPOERNA MILD MERAH 16", 2, "PCS", 35400, 0, 70800),
    ("JANAKA 12", 2, "PCS", 9900, 0, 19800),
    ("ZZY KRETEK", 2, "PCS", 8700, 0, 17400),
    ("CLEO WATER CUP 150 ML (1 KRT=36 PCS)", 1, "KRT", 155900, 0, 155900),
    ("AQUA BTL", 1, "BTL", 21000, 0, 21000),
    ("ADEM SARI LBR", 1, "LBR", 50700, 0, 50700),
    ("CHIKI BALLS 16 GR RP 2000", 1, "LBR", 49200, 0, 49200),
    ("FRENCH FRIES JUAL RP 2000", 1, "LBR", 18200, 0, 18200),
    ("MAKARENA SAK 20 GR", 1, "LBR", 16500, 0, 16500),
    ("POTABEE SAK 15 GR (1 LBR=10 PCS)", 1, "LBR", 16200, 0, 16200),
    ("OKEY SNACK RING SAK", 1, "LBR", 8900, 0, 8900),
    ("OKEY POPCORN 20 GR (1 LBR=10 PCS)", 1, "LBR", 49200, 0, 49200),
    ("DK PILUS SAK (1 PK=20PCS)", 1, "PAK", 8000, 0, 8000),
    ("MITU TISU PAS 50'S", 1, "PCS6", 24200, 0, 24200),
    ("KLIN SOFTERGENT K 400 GR (1LBR=6PCS)", 1, "LBR6", 28700, 0, 28700),
    ("MITU TISU BABY REGULER REFILL 50'S", 1, "PCS", 10200, 0, 10200),
    ("DOWNY PARFUM SAK 10 ML (RP 1000)", 5, "LSN", 11800, 0, 59000),
    ("LE MINERALE BOTOL", 1, "KRT", 29000, 0, 29000),
    ("TEA JUS SAK", 1, "BAL", 18300, 0, 18300),
    ("TEA JUS SAK", 1, "BD5", 15500, 0, 15500),
    ("KWANG RE-BO SAK (1PK=20PCS)", 2, "PAK", 16900, 0, 33800),
    ("CERELAC SAK BM/KH(1LB=8PCS)", 2, "LBR", 13600, 0, 27200),
    ("PROMINA SAK 20 GR CPR (1LB=6PCS)", 1, "LBR", 12300, 0, 12300),
    ("LUWAK WHITE KOFFIE (1 KRT=12 LBR)", 1, "LBR3", 44100, 0, 44100),
    ("TORABIKA CREAMY LATTE (1LBR=10PC)", 1, "LBR3", 47900, 0, 47900),
    ("KAPAL API MIX", 1, "BD3", 49200, 0, 49200),
    ("GOOD DAY CAPUCINO", 3, "LBR", 20500, 0, 61500),
    ("SEGAR DINGIN SAK", 3, "LBR", 8500, 0, 25500),
    ("PROCHIZ GOLD SLICE 2 (1LBR=8 PCS)", 1, "LBR", 14300, 0, 14300),
    ("BENDERA SAK PUTIH(1PK=6PCS)", 3, "PAK", 7900, 0, 23700),
    ("SEDAP KECAP REFIL 250 G", 1, "BD3", 21300, 0, 21300),
    ("ABC KECAP 250 G REFIL", 1, "BD3", 21200, 0, 21200),
    ("BANGO KECAP 77 G REFIL", 1, "LSN", 14900, 0, 14900),
    ("NICE TISSUE KECIL 500 PLY (MP-12)", 1, "PCS3", 19900, 0, 19900),
    ("INDOMIE KOCOK BANDUNG", 1, "BD10", 29500, 0, 29500),
    ("INDOMIE GORENG RENDANG", 1, "BD10", 29500, 0, 29500),
    ("INDOMIE SOTO", 1, "BD10", 28000, 0, 28000),
    ("INDOMIE GORENG ACEH", 1, "PCS10", 29500, 0, 29500),
    ("INDOFOOD BUMBU 45 GR (1 KRT=1 BOX)", 1, "LSN", 61700, 0, 61700),
    ("SEDAP KECAP SPESIAL 77 G NETTO", 1, "PCS6", 7400, 0, 7400),
    ("SEDAP KECAP RF 77 G (NETTO)", 5, "PCS", 1400, 0, 7000),
    ("INDOFOOD RACIK SAYUR ASEM (1 LBR=10 PC)", 1, "LBR", 16600, 0, 16600),
    ("MAMA LIME 58 G REFIL", 1, "BD6", 5300, 0, 5300),
    ("ULTRAFLU", 1, "BOX", 78100, 0, 78100)
])

# -------------------------------------------------------------
# IMAGE (106) & IMAGE (107).jpg
# -------------------------------------------------------------
# Inv 47
add_invoice("POS:2106-0027", "LOTTE Grosir", "2026-05-08 15:16", 552484, "VOUCHER / CASH", "FAUZAN NUGRAH", "Image (106/107).jpg", [
    ("TEH BOTOL ORIG FLAVOR 24X170ML", 1, "CTN", 18500, 0, 18500),
    ("PANTHER MIXFRUIT 24X170ML", 1, "CTN", 21700, 0, 21700),
    ("TEH PUCUK HARUM 350 ML", 24, "BTL", 3400, 21216, 60384),
    ("MILO COKLAT PREMIUM 220 ML", 12, "BTL", 3300, 4500, 35100),
    ("S... SESAME OIL BTL 600 ML", 1, "BTL", 79800, 0, 79800),
    ("DANDANG TEH GULA CELUP 1CX18", 1, "BOX", 9500, 0, 9500),
    ("NU MATCHA LATTEA 225ML", 3, "BTL", 5600, 0, 16800),
    ("OCHAKAT KAT RTD CAN 240ML", 3, "CAN", 10500, 0, 31500),
    ("AIR FRESH BOTTLE-GRD AVENT 104L", 1, "BTL", 33300, 0, 33300),
    ("AJINOMOTO MSG 250G EA", 1, "PCS", 13800, 0, 13800),
    ("SAORI SAUS TERIYAKI 133ML EA", 2, "BTL", 11500, 0, 23000),
    ("SAORI SAUS LADA HITAM 133ML", 1, "BTL", 11500, 0, 11500),
    ("INDOFOOD SAUS TOMAT 135ML EA", 3, "BTL", 6200, 0, 18600),
    ("SAORI SAUS TIRAM 135/133ML E", 6, "BTL", 11500, 0, 69000),
    ("SOKLIN LIQ ANIBAC 24X20ML", 1, "PCS", 9600, 0, 9600),
    ("SOKLIN VIOLET KOREAN 24X22ML", 1, "PCS", 9600, 0, 9600),
    ("CLEAR MENS PCOOL SPORT 12X10M", 2, "PCS", 10500, 0, 21000),
    ("SK LIQ WHITE&BRIGHT 24X20ML", 1, "PCS", 9600, 0, 9600),
    ("DOVE SHAMPOO ANTI DANDRUFF 12X9/8ML", 1, "PCS", 9800, 0, 9800),
    ("DOVE SHAMPOO DAILY SHINE 12X10ml", 1, "PCS", 9800, 0, 9800),
    ("FRESTEA APPLE PET 350 ML", 1, "BTL", 5500, 0, 5500),
    ("SO KLIN SFT STRW ROSES 41/43g", 1, "PCS", 5300, 0, 5300),
    ("SO KLIN SFT PINK ROSES 45/43g", 1, "PCS", 4900, 0, 4900),
    ("RINSO MOLTO ULTRASH 42/403R", 1, "PCS", 5000, 0, 5000),
    ("RINSO MOLTO PURPLE 42/403R", 1, "PCS", 5100, 0, 5100),
    ("RINSO MOLTO SOFT PWD 210G", 3, "PCS", 4600, 0, 13800)
])


# Write to worksheet
for row in invoices_data:
    ws_invoices.append(row)

for row in items_data:
    ws_items.append(row)

# Formatting Styles
font_header = Font(name="Segoe UI", size=11, bold=True, color="FFFFFF")
fill_header_inv = PatternFill(start_color="1F4E79", end_color="1F4E79", fill_type="solid")
fill_header_itm = PatternFill(start_color="203764", end_color="203764", fill_type="solid")

font_body = Font(name="Segoe UI", size=10)
align_left = Alignment(horizontal="left", vertical="center")
align_right = Alignment(horizontal="right", vertical="center")
align_center = Alignment(horizontal="center", vertical="center")

thin_border = Border(
    left=Side(style='thin', color='D9D9D9'),
    right=Side(style='thin', color='D9D9D9'),
    top=Side(style='thin', color='D9D9D9'),
    bottom=Side(style='thin', color='D9D9D9')
)

# Format Invoices Sheet
for col_idx, cell in enumerate(ws_invoices[1], start=1):
    cell.font = font_header
    cell.fill = fill_header_inv
    cell.alignment = align_center

for row in ws_invoices.iter_rows(min_row=2, max_row=ws_invoices.max_row, min_col=1, max_col=len(headers_invoices)):
    for col_idx, cell in enumerate(row, start=1):
        cell.font = font_body
        cell.border = thin_border
        if col_idx in [1, 2, 4, 7, 8, 9]:
            cell.alignment = align_center
        elif col_idx in [3]:
            cell.alignment = align_left
        elif col_idx in [5]:
            cell.alignment = align_center
            cell.number_format = "#,##0"
        elif col_idx in [6]:
            cell.alignment = align_right
            cell.number_format = "Rp #,##0"

# Format Items Sheet
for col_idx, cell in enumerate(ws_items[1], start=1):
    cell.font = font_header
    cell.fill = fill_header_itm
    cell.alignment = align_center

for row in ws_items.iter_rows(min_row=2, max_row=ws_items.max_row, min_col=1, max_col=len(headers_items)):
    for col_idx, cell in enumerate(row, start=1):
        cell.font = font_body
        cell.border = thin_border
        if col_idx in [1, 2, 3, 7]:
            cell.alignment = align_center
        elif col_idx in [4, 5]:
            cell.alignment = align_left
        elif col_idx in [6]:
            cell.alignment = align_center
            cell.number_format = "#,##0.##"
        elif col_idx in [8, 9, 10]:
            cell.alignment = align_right
            cell.number_format = "Rp #,##0"

# Auto-adjust column widths
for ws in [ws_invoices, ws_items]:
    for col in ws.columns:
        max_len = 0
        col_letter = get_column_letter(col[0].column)
        for cell in col:
            val_str = str(cell.value or '')
            if cell.number_format and "Rp" in cell.number_format and isinstance(cell.value, (int, float)):
                val_str = f"Rp {cell.value:,.0f}"
            max_len = max(max_len, len(val_str))
        ws.column_dimensions[col_letter].width = max(max_len + 4, 12)

# Save file
output_path = r"C:\Users\diora\.gemini\antigravity-ide\brain\3a3ddade-ea56-4026-9ac4-091694b030c4\invoices_and_items.xlsx"
wb.save(output_path)
print(f"SUCCESS: Generated {output_path}")
print(f"Total Invoices: {len(invoices_data)}")
print(f"Total Items: {len(items_data)}")
