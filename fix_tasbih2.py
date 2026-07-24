with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\tasbih\index.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Fix: Use single AudioContext stored in this.audioCtx
old_playSound = """playSound(type) {
                    if (!this.soundEnabled) return;
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
"""

new_playSound = """playSound(type) {
                    if (!this.soundEnabled) return;
                    try {
                        // Single AudioContext reused across all calls
                        if (!this.audioCtx) {
                            this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                        }
                        const ctx = this.audioCtx;
                        if (ctx.state === 'suspended') ctx.resume();
"""

content = content.replace(old_playSound, new_playSound)

# Also fix increment to call resetCounter properly after 99 complete
old_alert_block = """setTimeout(() => {
                                    alert('🕋 Namaz 99 tamamlandı! Allah kabul etsin.');
                                }, 300);
                                
                                // Reset for next round
                                this.resetCounter();"""

new_alert_block = """setTimeout(() => {
                                    alert('🕋 Namaz 99 tamamlandı! Allah kabul etsin.');
                                }, 300);
                                
                                // Reset for next round
                                this.namaz99Stage = 0;
                                this.counter = 0;
                                this.target = this.namaz99Stages[0].target;"""

content = content.replace(old_alert_block, new_alert_block)

with open(r'C:\nodejs-mysql\HuzurVakti\resources\views\tasbih\index.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("Fixed!")