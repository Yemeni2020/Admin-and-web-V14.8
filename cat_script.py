from pathlib import Path
text = Path('resources/themes/otex/theme-views/product/details.blade.php').read_text()
print('if', text.count('@if'))
print('endif', text.count('@endif'))

