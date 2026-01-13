from pathlib import Path\ntext = Path('resources/themes/otex/theme-views/product/details.blade.php').read_text()\nprint(text.count('@if (!empty())'))
