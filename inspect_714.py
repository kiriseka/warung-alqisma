import pandas as pd

df = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\additional.xlsx', sheet_name='REKAP PER ITEM')
df_714 = df[df['NO NOTA'] == 'T2607140216']
print(df_714[['NAMA BARANG', 'NO NOTA', 'HARGA BELI PER KARTON', 'SATUAN UNIT', 'HARGA BELI SATUAN', 'QTY BELI', 'HARGA BELI TOTAL']].to_string())
print("\nSum of HARGA BELI PER KARTON:", df_714['HARGA BELI PER KARTON'].sum())
print("Sum of HARGA BELI TOTAL:", df_714['HARGA BELI TOTAL'].sum())
