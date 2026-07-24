with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\prayer\index.php', 'r', encoding='utf-8') as f:
    content = f.read()

checks = [
    'generateCalendar',
    'dayHasPrayers',
    'showDayPrayers',
    'selectedMonthDay',
    'selectedMonthDayPrayers',
    'animate-scale-in',
    'viewMode',
    'weeklyTimes',
    'monthly',
]

for c in checks:
    found = c in content
    print('  ' + ('YES' if found else 'NO') + ' ' + c)