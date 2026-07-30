import pandas as pd

df1 = pd.read_excel(r'd:\laravel\warung-alqisma\raw_note\rekap_pembelian.xlsx', sheet_name='Invoices')
print("rekap_pembelian.xlsx Invoices count:", len(df1))
print("rekap_pembelian.xlsx Invoices columns:", df1.columns.tolist())
