import pandas as pd
import sys
import json
import os


def main():
    if len(sys.argv) < 2:
        print("Usage: python main.py <csv-path-or-filename>")
        sys.exit(1)

    arg = sys.argv[1]

    # If argument is an existing file path, use it. Otherwise try uploads folder.
    if os.path.isfile(arg):
        csv_path = arg
    else:
        candidate = os.path.join('storage', 'app', 'public', 'uploads', arg)
        if os.path.isfile(candidate):
            csv_path = candidate
        else:
            csv_path = os.path.expanduser(arg)

    try:
        df = pd.read_csv(csv_path)
    except Exception as e:
        print('Error reading CSV:', str(e))
        sys.exit(1)

    # If label column not found, try common delimiters and reread
    if 'label' not in df.columns:
        tried = False
        for sep in [';', '\t', '|', ',']:
            try:
                df_alt = pd.read_csv(csv_path, sep=sep)
            except Exception:
                continue
            if 'label' in df_alt.columns:
                df = df_alt
                tried = True
                break

        if not tried and all(';' not in c for c in df.columns):
            # final attempt: if single column contains separators in header or values, try splitting
            if len(df.columns) == 1:
                single = df.columns[0]
                if ';' in single:
                    try:
                        df = pd.read_csv(csv_path, sep=';')
                        tried = 'label' in df.columns
                    except Exception:
                        tried = False

        if 'label' not in df.columns:
            print("CSV does not contain 'label' column. Available columns:", list(df.columns))
            print('First rows (json):')
            try:
                print(df.head().to_json(orient='records', force_ascii=False))
            except Exception:
                print(df.head())
            sys.exit(1)

    # Normalize label column
    if 'label' not in df.columns and len(df.columns) == 1:
        # try to extract label from a combined column like "komentar;label"
        col0 = df.columns[0]
        df[col0] = df[col0].astype(str)
        df['label'] = df[col0].str.split(';').str[-1].str.strip()

    df['label'] = df['label'].astype(str).str.strip().str.lower()

    # Count only the three expected labels
    expected = ['positif', 'negatif', 'netral']
    counts = {k: 0 for k in expected}
    vc = df['label'].value_counts()
    for k in expected:
        counts[k] = int(vc.get(k, 0))

    print(json.dumps(counts, ensure_ascii=False))


if __name__ == '__main__':
    main()