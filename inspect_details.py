import pandas as pd

df_rekap_inv = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\rekap_pembelian.xlsx', sheet_name='Invoices')
df_rekap_itm = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\rekap_pembelian.xlsx', sheet_name='Invoice_Items')

df_add_item = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\additional.xlsx', sheet_name='REKAP PER ITEM')
df_add_nota = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\additional.xlsx', sheet_name='REKAP NOTA')

print("--- REKAP NOTA in additional.xlsx ---")
print(df_add_nota)

print("\n--- REKAP PER ITEM head in additional.xlsx ---")
print(df_add_item.head(10))
print(f"Total rows in REKAP PER ITEM: {len(df_add_item)}")
print(f"Unique NOTA in REKAP PER ITEM: {df_add_item['NO NOTA'].unique()}")

print("\n--- Summary of rekap_pembelian.xlsx ---")
print(f"Invoices count: {len(df_rekap_inv)}")
print(f"Invoice items count: {len(df_rekap_itm)}")
