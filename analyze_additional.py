import pandas as pd

df_add_item = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\additional.xlsx', sheet_name='REKAP PER ITEM')
df_add_nota = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\additional.xlsx', sheet_name='REKAP NOTA')

print("--- Columns in REKAP PER ITEM ---")
print(df_add_item.columns.tolist())

print("\n--- Value counts of NO NOTA in REKAP PER ITEM ---")
print(df_add_item['NO NOTA'].value_counts(dropna=False))

print("\n--- Rows grouped by NO NOTA ---")
for nota, group in df_add_item.groupby('NO NOTA', dropna=False):
    print(f"\nNO NOTA: {nota} (Count: {len(group)})")
    print(group[['NAMA BARANG', 'SUPPLIER', 'NO NOTA', 'HARGA BELI PER KARTON', 'SATUAN UNIT', 'HARGA BELI SATUAN', 'QTY BELI', 'HARGA BELI TOTAL', 'HARGA JUAL SATUAN']].head(5))

print("\n--- Non-null HARGA JUAL SATUAN ---")
print(df_add_item[df_add_item['HARGA JUAL SATUAN'].notna()])
