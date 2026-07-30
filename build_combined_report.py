import pandas as pd
import openpyxl
from openpyxl.styles import Font, PatternFill, Alignment, Border, Side
from openpyxl.utils import get_column_letter

# Load existing rekap_pembelian.xlsx
file_rekap = r'd:\laravel\warung-alqisma\raw_note\rekap_pembelian.xlsx'
df_invoices_existing = pd.read_excel(file_rekap, sheet_name='Invoices')
df_items_existing = pd.read_excel(file_rekap, sheet_name='Invoice_Items')

# Load additional.xlsx
file_add = r'd:\laravel\warung-alqisma\raw_note\additional.xlsx'
df_add_nota = pd.read_excel(file_add, sheet_name='REKAP NOTA')
df_add_items = pd.read_excel(file_add, sheet_name='REKAP PER ITEM')
df_add_items = df_add_items.dropna(how='all', subset=['NAMA BARANG', 'NO NOTA'])

# Counter setup
start_inv_id = len(df_invoices_existing) + 1  # 48
start_item_id = len(df_items_existing) + 1   # 538

new_invoices = []
new_items = []

# Map additional invoices
nota_map = {
    'T2606010157': {
        'inv_id': f'INV-{start_inv_id:03d}',
        'date': '2026-06-01',
        'supplier': 'CV. Mitra Buana',
        'payment': 'CASH',
        'cashier': '-',
        'source': 'additional.xlsx'
    },
    'T26060100118': {
        'inv_id': f'INV-{start_inv_id+1:03d}',
        'date': '2026-06-10',
        'supplier': 'CV. Mitra Buana',
        'payment': 'CASH',
        'cashier': '-',
        'source': 'additional.xlsx'
    },
    'T2607140216': {
        'inv_id': f'INV-{start_inv_id+2:03d}',
        'date': '2026-07-14',
        'supplier': 'CV. Mitra Buana',
        'payment': 'CASH',
        'cashier': '-',
        'source': 'additional.xlsx'
    }
}

item_counter = start_item_id

# Process items for additional invoices
for nota_no, grp in df_add_items.groupby('NO NOTA', sort=False):
    if nota_no not in nota_map:
        continue
    meta = nota_map[nota_no]
    inv_id = meta['inv_id']
    supplier = meta['supplier']
    
    total_inv_amount = 0
    total_inv_items = len(grp)
    
    for idx, row in grp.iterrows():
        item_id = f"ITM-{item_counter:04d}"
        item_name = str(row['NAMA BARANG']).strip()
        
        # Determine Qty, Unit, Unit Price, Subtotal
        qty = row['QTY BELI']
        if pd.isna(qty) or qty == 0:
            qty = 1.0
            
        subtotal = row['HARGA BELI TOTAL']
        unit_price = row['HARGA BELI SATUAN']
        pack_price = row['HARGA BELI PER KARTON']
        
        if pd.isna(subtotal) or subtotal == 0:
            if not pd.isna(pack_price) and pack_price > 0:
                subtotal = pack_price * qty
            else:
                subtotal = 0.0
                
        if pd.isna(unit_price) or unit_price == 0:
            if qty > 0:
                unit_price = subtotal / qty
            else:
                unit_price = subtotal
                
        unit = "PCS"
        if "BOX" in item_name.upper():
            unit = "BOX"
        elif "LBR" in item_name.upper() or "LEMBAR" in item_name.upper():
            unit = "LBR"
        elif "PAK" in item_name.upper() or "PACK" in item_name.upper():
            unit = "PAK"
        elif "SLOP" in item_name.upper():
            unit = "SLOP"
        elif "BTL" in item_name.upper() or "BOTOL" in item_name.upper():
            unit = "BTL"
        elif "REFIL" in item_name.upper() or "REF" in item_name.upper():
            unit = "PCS"
            
        discount = 0.0
        
        new_items.append({
            'Item ID': item_id,
            'Invoice ID': inv_id,
            'Invoice Number': nota_no,
            'Supplier Name': supplier,
            'Item Name': item_name,
            'Qty': qty,
            'Unit': unit,
            'Unit Price (Rp)': round(unit_price, 2),
            'Discount (Rp)': discount,
            'Subtotal (Rp)': round(subtotal, 2)
        })
        
        total_inv_amount += round(subtotal, 2)
        item_counter += 1
        
    # Get exact invoice total from df_add_nota if available
    nota_row = df_add_nota[df_add_nota['NO NOTA'] == nota_no]
    if not nota_row.empty and not pd.isna(nota_row.iloc[0]['NILAI']):
        total_inv_amount = float(nota_row.iloc[0]['NILAI'])
        
    new_invoices.append({
        'Invoice ID': inv_id,
        'Invoice Number': nota_no,
        'Supplier / Store Name': supplier,
        'Invoice Date': meta['date'],
        'Total Items': total_inv_items,
        'Total Amount (Rp)': total_inv_amount,
        'Payment Method': meta['payment'],
        'Cashier': meta['cashier'],
        'Source Image': meta['source']
    })

# Combine DataFrames
df_invoices_new = pd.DataFrame(new_invoices)
df_items_new = pd.DataFrame(new_items)

df_invoices_combined = pd.concat([df_invoices_existing, df_invoices_new], ignore_index=True)
df_items_combined = pd.concat([df_items_existing, df_items_new], ignore_index=True)

# Build Supplier Summary
df_supplier_summary = df_invoices_combined.groupby('Supplier / Store Name').agg(
    Total_Invoices=('Invoice ID', 'count'),
    Total_Items=('Total Items', 'sum'),
    Total_Spending_Rp=('Total Amount (Rp)', 'sum')
).reset_index().sort_values(by='Total_Spending_Rp', ascending=False)

df_supplier_summary.rename(columns={
    'Supplier / Store Name': 'Supplier / Store Name',
    'Total_Invoices': 'Total Invoices',
    'Total_Items': 'Total Items Purchased',
    'Total_Spending_Rp': 'Total Spending (Rp)'
}, inplace=True)

# Save to Excel using openpyxl for premium styling
wb = openpyxl.Workbook()

# Sheet 1: Executive Summary / Overview
ws_summary = wb.active
ws_summary.title = "Supplier_Summary"

# Sheet 2: Invoices
ws_invoices = wb.create_sheet(title="Invoices")

# Sheet 3: Invoice_Items
ws_items = wb.create_sheet(title="Invoice_Items")

# Styling Tokens
font_title = Font(name="Segoe UI", size=14, bold=True, color="1F4E79")
font_header = Font(name="Segoe UI", size=11, bold=True, color="FFFFFF")
fill_header_inv = PatternFill(start_color="1F4E79", end_color="1F4E79", fill_type="solid")
fill_header_itm = PatternFill(start_color="203764", end_color="203764", fill_type="solid")
fill_header_sum = PatternFill(start_color="2E75B6", end_color="2E75B6", fill_type="solid")

font_body = Font(name="Segoe UI", size=10)
font_total = Font(name="Segoe UI", size=11, bold=True)

align_left = Alignment(horizontal="left", vertical="center")
align_right = Alignment(horizontal="right", vertical="center")
align_center = Alignment(horizontal="center", vertical="center")

thin_border = Border(
    left=Side(style='thin', color='D9D9D9'),
    right=Side(style='thin', color='D9D9D9'),
    top=Side(style='thin', color='D9D9D9'),
    bottom=Side(style='thin', color='D9D9D9')
)

double_bottom_border = Border(
    top=Side(style='thin', color='000000'),
    bottom=Side(style='double', color='000000')
)

# 1. Write Supplier Summary
headers_sum = list(df_supplier_summary.columns)
ws_summary.append(headers_sum)
for r in df_supplier_summary.itertuples(index=False):
    ws_summary.append(list(r))

# Add Total Row in Supplier Summary
total_inv_count = df_supplier_summary['Total Invoices'].sum()
total_items_count = df_supplier_summary['Total Items Purchased'].sum()
total_spend = df_supplier_summary['Total Spending (Rp)'].sum()
ws_summary.append(["GRAND TOTAL", total_inv_count, total_items_count, total_spend])

# Format Supplier Summary
for cell in ws_summary[1]:
    cell.font = font_header
    cell.fill = fill_header_sum
    cell.alignment = align_center

for row in ws_summary.iter_rows(min_row=2, max_row=ws_summary.max_row, min_col=1, max_col=4):
    is_last = (row[0].row == ws_summary.max_row)
    for col_idx, cell in enumerate(row, start=1):
        cell.font = font_total if is_last else font_body
        cell.border = double_bottom_border if is_last else thin_border
        if col_idx == 1:
            cell.alignment = align_left
        elif col_idx in [2, 3]:
            cell.alignment = align_center
            cell.number_format = "#,##0"
        elif col_idx == 4:
            cell.alignment = align_right
            cell.number_format = "Rp #,##0"

# 2. Write Invoices
headers_inv = list(df_invoices_combined.columns)
ws_invoices.append(headers_inv)
for r in df_invoices_combined.itertuples(index=False):
    ws_invoices.append(list(r))

# Format Invoices
for cell in ws_invoices[1]:
    cell.font = font_header
    cell.fill = fill_header_inv
    cell.alignment = align_center

for row in ws_invoices.iter_rows(min_row=2, max_row=ws_invoices.max_row, min_col=1, max_col=len(headers_inv)):
    for col_idx, cell in enumerate(row, start=1):
        cell.font = font_body
        cell.border = thin_border
        if col_idx in [1, 2, 4, 7, 8, 9]:
            cell.alignment = align_center
        elif col_idx == 3:
            cell.alignment = align_left
        elif col_idx == 5:
            cell.alignment = align_center
            cell.number_format = "#,##0"
        elif col_idx == 6:
            cell.alignment = align_right
            cell.number_format = "Rp #,##0"

# 3. Write Invoice Items
headers_itm = list(df_items_combined.columns)
ws_items.append(headers_itm)
for r in df_items_combined.itertuples(index=False):
    ws_items.append(list(r))

# Format Items
for cell in ws_items[1]:
    cell.font = font_header
    cell.fill = fill_header_itm
    cell.alignment = align_center

for row in ws_items.iter_rows(min_row=2, max_row=ws_items.max_row, min_col=1, max_col=len(headers_itm)):
    for col_idx, cell in enumerate(row, start=1):
        cell.font = font_body
        cell.border = thin_border
        if col_idx in [1, 2, 3, 7]:
            cell.alignment = align_center
        elif col_idx in [4, 5]:
            cell.alignment = align_left
        elif col_idx == 6:
            cell.alignment = align_center
            cell.number_format = "#,##0.##"
        elif col_idx in [8, 9, 10]:
            cell.alignment = align_right
            cell.number_format = "Rp #,##0"

# Auto-adjust column widths
for ws in [ws_summary, ws_invoices, ws_items]:
    for col in ws.columns:
        max_len = 0
        col_letter = get_column_letter(col[0].column)
        for cell in col:
            val_str = str(cell.value or '')
            if cell.number_format and "Rp" in cell.number_format and isinstance(cell.value, (int, float)):
                val_str = f"Rp {cell.value:,.0f}"
            max_len = max(max_len, len(val_str))
        ws.column_dimensions[col_letter].width = max(max_len + 4, 12)

# Save output files
output_artifact = r"C:\Users\diora\.gemini\antigravity-ide\brain\3a3ddade-ea56-4026-9ac4-091694b030c4\rekap_pembelian_combined.xlsx"
wb.save(output_artifact)
print(f"SUCCESS: Saved combined excel to {output_artifact}")
print(f"Total Invoices: {len(df_invoices_combined)}")
print(f"Total Items: {len(df_items_combined)}")
print(f"Total Spending: Rp {df_invoices_combined['Total Amount (Rp)'].sum():,.0f}")
