import pandas as pd

df_items = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\additional.xlsx', sheet_name='REKAP PER ITEM')
df_items = df_items.dropna(how='all', subset=['NAMA BARANG', 'NO NOTA'])

for nota, grp in df_items.groupby('NO NOTA'):
    print(f"\n=================== NOTA: {nota} ===================")
    print(f"Item Count: {len(grp)}")
    for idx, r in grp.iterrows():
        name = r['NAMA BARANG']
        supplier = r['SUPPLIER']
        price_pack = r['HARGA BELI PER KARTON']
        sat_unit = r['SATUAN UNIT']
        unit_price = r['HARGA BELI SATUAN']
        qty = r['QTY BELI']
        total = r['HARGA BELI TOTAL']
        print(f" - {name} | PackPrice: {price_pack} | SatUnit: {sat_unit} | UnitPrice: {unit_price} | Qty: {qty} | Subtotal: {total}")
