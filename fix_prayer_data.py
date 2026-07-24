with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\prayer\index.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Add notificationPrayers to data section
old_data = '''selectedMonthDay: null,
                selectedMonthDayPrayers: [],
                filteredCities: [],'''

new_data = '''selectedMonthDay: null,
                selectedMonthDayPrayers: [],
                notificationPrayers: [],
                filteredCities: [],'''

content = content.replace(old_data, new_data)

with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\prayer\index.php', 'w', encoding='utf-8') as f:
    f.write(content)
print("Data updated")