with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\layouts\main.php', 'r', encoding='utf-8') as f:
    content = f.read()

checks = [
    ('html has themeToggle', 'x-data="themeToggle()"'),
    ('body NO themeToggle', 'body x-data="themeToggle()"'),
    ('darkMode class', 'darkMode:'),
    ('body dark classes', 'dark:bg-gray-950'),
]

for name, text in checks:
    result = text in content
    print('  ' + ('YES' if result else 'NO') + ' ' + name)