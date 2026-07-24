with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\tasbih\index.php', 'r', encoding='utf-8') as f:
    content = f.read()

checks = [
    ('toast state', 'toast: { show: false'),
    ('showToast', 'showToast'),
    ('completion toast', "toast = { show: true, message"),
    ('saveSession toast', 'showToast'),
    ('completion sound', "playSound('completion')"),
    ('z-index', 'z-'),
]

for name, text in checks:
    found = text in content
    print('  ' + ('YES' if found else 'NO') + ' ' + name)