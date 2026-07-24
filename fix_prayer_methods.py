with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\prayer\index.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Find processTodayTimes and add notificationPrayers initialization there
old_process = '''const futurePrayers = this.todayTimes.filter(p => p.status !== 'past');
                    this.nextPrayer = futurePrayers.length > 0 ? futurePrayers[0] : null;'''

new_process = '''const futurePrayers = this.todayTimes.filter(p => p.status !== 'past');
                    this.nextPrayer = futurePrayers.length > 0 ? futurePrayers[0] : null;

                    // Initialize notification prayers
                    this.notificationPrayers = this.todayTimes.map(p => ({
                        name: p.name,
                        time: p.time,
                        minutesBefore: 10,
                        enabled: true
                    }));'''

content = content.replace(old_process, new_process)

# Fix addToCalendar method
old_add = '''addToCalendar(type) {
                    alert(type + ' takvimine eklenecek');
                }'''

new_add = '''addToCalendar(type) {
                    if (!this.todayTimes.length) return;
                    
                    const today = new Date();
                    const dateStr = today.toISOString().split('T')[0];
                    const events = this.todayTimes.filter(p => p.time && p.time !== '--:--');
                    
                    if (type === 'google') {
                        const urls = events.map(p => {
                            const [h, m] = p.time.split(':').map(Number);
                            const start = new Date(today.getFullYear(), today.getMonth(), today.getDate(), h, m);
                            const end = new Date(start.getTime() + 20 * 60000);
                            const fmt = (d) => d.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
                            return `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(p.name + ' Namazı')}&dates=${fmt(start)}/${fmt(end)}&details=${encodeURIComponent('Huzur Vakti uygulaması üzerinden eklendi')}`;
                        });
                        urls.forEach(u => window.open(u, '_blank'));
                    } else if (type === 'apple') {
                        // Apple Calendar doesn't have direct web URL, show info
                        alert('Apple Takvim için: ayarlarından ICS dosyasını indirip içe aktarın.');
                    } else if (type === 'ics') {
                        this.downloadICS(events, dateStr);
                    }
                },
                
                downloadICS(events, dateStr) {
                    const today = new Date();
                    const dtStamp = new Date().toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
                    
                    let ics = 'BEGIN:VCALENDAR\nVERSION:2.0\nPRODID:-//Huzur Vakti//Namaz Vakitleri//TR\nCALSCALE:GREGORIAN\nMETHOD:PUBLISH\n';
                    
                    events.forEach(p => {
                        const [h, m] = p.time.split(':').map(Number);
                        const start = new Date(today.getFullYear(), today.getMonth(), today.getDate(), h, m);
                        const end = new Date(start.getTime() + 20 * 60000);
                        
                        const fmt = (d) => d.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
                        
                        ics += 'BEGIN:VEVENT\n';
                        ics += `UID:${p.name.toLowerCase()}-${dateStr}@huzurvakti\n`;
                        ics += `DTSTAMP:${dtStamp}\n`;
                        ics += `DTSTART:${fmt(start)}\n`;
                        ics += `DTEND:${fmt(end)}\n`;
                        ics += `SUMMARY:${p.name} Namazı\n`;
                        ics += `DESCRIPTION:Huzur Vakti uygulaması üzerinden eklendi\n`;
                        ics += 'END:VEVENT\n';
                    });
                    
                    ics += 'END:VCALENDAR';
                    
                    const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `namaz-vakitleri-${dateStr}.ics`;
                    a.click();
                    URL.revokeObjectURL(url);
                },'''

content = content.replace(old_add, new_add)

# Add showDayPrayers method and dayHasPrayers
old_show = '''showDayPrayers(day) {
                    alert(day.date + ' tarihli namaz vakitleri görüntülenecek');
                },'''

new_show = '''showDayPrayers(day) {
                    if (!day.currentMonth || !this.allPrayerData.length) return;
                    
                    const date = new Date(this.year, this.currentMonth, day.date);
                    const dateStr = date.toISOString().split('T')[0];
                    const dayData = this.allPrayerData.find(d => d.date.startsWith(dateStr));
                    
                    if (!dayData) return;
                    
                    const prayerMap = [
                        { key: 'fajr', name: 'İmsak', bgClass: 'bg-emerald-50' },
                        { key: 'sun', name: 'Güneş', bgClass: 'bg-amber-50' },
                        { key: 'dhuhr', name: 'Öğle', bgClass: 'bg-emerald-50' },
                        { key: 'asr', name: 'İkindi', bgClass: 'bg-orange-50' },
                        { key: 'maghrib', name: 'Akşam', bgClass: 'bg-red-50' },
                        { key: 'isha', name: 'Yatsı', bgClass: 'bg-indigo-50' }
                    ];
                    
                    this.selectedMonthDay = {
                        dayName: ['Pazar','Pazartesi','Salı','Çarşamba','Perşembe','Cuma','Cumartesi'][date.getDay()],
                        date: day.date,
                        prayers: prayerMap.map(p => ({
                            name: p.name,
                            time: dayData[p.key] || '--:--',
                            bgClass: p.bgClass
                        }))
                    };
                    this.selectedMonthDayPrayers = this.selectedMonthDay.prayers;
                },
                
                dayHasPrayers(day) {
                    if (!day.currentMonth || !this.allPrayerData.length) return false;
                    const date = new Date(this.year, this.currentMonth, day.date);
                    const dateStr = date.toISOString().split('T')[0];
                    return this.allPrayerData.some(d => d.date.startsWith(dateStr));
                },'''

content = content.replace(old_show, new_show)

with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\prayer\index.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("All methods updated!")