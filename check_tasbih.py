with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\tasbih\index.php', 'r', encoding='utf-8') as f:
    content = f.read()

checks = [
    ('playSound', 'playSound(type) {'),
    ('tick', "type === 'tick'"),
    ('transition', "type === 'transition'"),
    ('completion', "type === 'completion'"),
    ('increment', 'increment() {'),
    ('namaz99Mode', 'this.namaz99Mode'),
    ('transition call', "playSound('transition')"),
    ('completion call', "playSound('completion')"),
    ('resetCounter', 'this.resetCounter()'),
    ('alert', 'Namaz 99 tamamlandi'),
]

for name, text in checks:
    found = text in content
    status = 'YES' if found else 'NO'
    print('  ' + status + ' ' + name)