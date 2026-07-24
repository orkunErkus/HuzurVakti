# Read current file
with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\tasbih\index.php', 'r', encoding='utf-8') as f:
    content = f.read()

playSound_start = content.find('playSound(type) {')
increment_start = content.find('increment() {')
onDhikrChange_start = content.find('onDhikrChange() {')
resetCounter_start = content.find('resetCounter() {')

# New playSound method
new_playSound = '''playSound(type) {
                    if (!this.soundEnabled) return;
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
                        
                        if (type === 'transition') {
                            const playBeep = (freq, delay) => {
                                setTimeout(() => {
                                    const o = ctx.createOscillator();
                                    const g = ctx.createGain();
                                    o.connect(g);
                                    g.connect(ctx.destination);
                                    o.frequency.value = freq;
                                    o.type = 'sine';
                                    g.gain.value = 0.1;
                                    o.start();
                                    g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.12);
                                    o.stop(ctx.currentTime + 0.12);
                                }, delay);
                            };
                            playBeep(880, 0);
                            playBeep(1100, 150);
                        } else if (type === 'completion') {
                            [523.25, 659.25, 783.99, 1046.50].forEach((freq, i) => {
                                setTimeout(() => {
                                    const o = ctx.createOscillator();
                                    const g = ctx.createGain();
                                    o.connect(g);
                                    g.connect(ctx.destination);
                                    o.frequency.value = freq;
                                    o.type = 'sine';
                                    g.gain.value = 0.08;
                                    o.start();
                                    g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                                    o.stop(ctx.currentTime + 0.35);
                                }, i * 100);
                            });
                        } else if (type === 'tick') {
                            const o = ctx.createOscillator();
                            const g = ctx.createGain();
                            o.connect(g);
                            g.connect(ctx.destination);
                            o.frequency.value = 1400;
                            o.type = 'square';
                            g.gain.value = 0.04;
                            o.start();
                            g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.04);
                            o.stop(ctx.currentTime + 0.04);
                        }
                    } catch (e) {
                        console.warn('Ses çalınamadı:', e);
                    }
                },'''

# New increment method
new_increment = '''increment() {
                    this.counter++;
                    this.animateCounter = true;
                    setTimeout(() => { this.animateCounter = false; }, 100);

                    this.playSound('tick');

                    if (this.vibrationEnabled && navigator.vibrate) {
                        navigator.vibrate(5);
                    }

                    if (this.counter >= this.target) {
                        if (this.namaz99Mode) {
                            if (this.namaz99Stage < this.namaz99Stages.length - 1) {
                                this.playSound('transition');
                                if (this.vibrationEnabled && navigator.vibrate) {
                                    navigator.vibrate([50, 30, 50]);
                                }
                                
                                const completedStage = this.namaz99Stages[this.namaz99Stage];
                                this.history.push({
                                    dhikr: completedStage.name,
                                    count: this.counter,
                                    date: new Date().toLocaleString('tr-TR')
                                });
                                
                                this.namaz99Stage++;
                                this.counter = 0;
                                this.target = this.namaz99Stages[this.namaz99Stage].target;
                            } else {
                                this.playSound('completion');
                                if (this.vibrationEnabled && navigator.vibrate) {
                                    navigator.vibrate([100, 50, 100, 50, 200]);
                                }
                                
                                const completedStage = this.namaz99Stages[this.namaz99Stage];
                                this.history.push({
                                    dhikr: completedStage.name,
                                    count: this.counter,
                                    date: new Date().toLocaleString('tr-TR')
                                });
                                
                                setTimeout(() => {
                                    alert('🕋 Namaz 99 tamamlandı! Allah kabul etsin.');
                                }, 300);
                                
                                this.resetCounter();
                            }
                        } else {
                            if (this.vibrationEnabled && navigator.vibrate) {
                                navigator.vibrate([100, 50, 100]);
                            }
                            this.playSound('completion');
                        }
                    }
                },'''

# Replace playSound
content = content[:playSound_start] + new_playSound + content[increment_start:]

# Recalculate positions after first replacement
increment_start = content.find('increment() {')
onDhikrChange_start = content.find('onDhikrChange() {')

# Replace increment
content = content[:increment_start] + new_increment + content[onDhikrChange_start:]

# Write back
with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\tasbih\index.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("Done!")