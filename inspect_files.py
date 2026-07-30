import pandas as pd
import json

def inspect_excel(filename):
    xl = pd.ExcelFile(filename)
    result = {}
    print(f"=== {filename} ===")
    for sheet in xl.sheet_names:
        df = pd.read_excel(xl, sheet)
        print(f"\nSheet: {sheet}")
        print(f"Shape: {df.shape}")
        print("Columns:", list(df.columns))
        print("Sample data:")
        print(df.head(5))
        result[sheet] = {
            "columns": list(df.columns),
            "rows": len(df),
            "sample": df.head(3).to_dict(orient="records")
        }
    return result

r1 = inspect_excel(r"d:\laravel\warung-alqisma\raw_note\rekap_pembelian.xlsx")
r2 = inspect_excel(r"d:\laravel\warung-alqisma\raw_note\additional.xlsx")

