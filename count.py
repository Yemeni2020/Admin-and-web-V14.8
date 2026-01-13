from pathlib import Path
text = Path('resources/themes/otex/theme-views/product/details.blade.php').read_text()
print(text.count('@if (!empty())'))

