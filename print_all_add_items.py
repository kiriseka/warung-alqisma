import pandas as pd

df_add_item = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\additional.xlsx', sheet_name='REKAP PER ITEM')
df_add_item = df_add_item.dropna(how='all', subset=['NAMA BARANG', 'NO NOTA'])

print(f"Total non-empty item rows: {len(df_add_item)}")
print(df_add_item.to_string())
