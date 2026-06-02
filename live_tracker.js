class LiveTracker {
    constructor() {
        this.startTime = null;
        this.activePlatform = null;
        this.timerInterval = null;
        this.secondsElapsed = 0;
        
        this.init();
    }

    init() {
        document.querySelectorAll('.launch-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const platform = btn.dataset.platform;
                const url = btn.dataset.url;
                this.startTracking(platform, url);
            });
        });

        document.getElementById('stop-tracking')?.addEventListener('click', () => {
            this.stopTracking();
        });
    }

    startTracking(platform, url) {
        if (this.activePlatform) {
            this.stopTracking();
        }

        this.activePlatform = platform;
        this.startTime = Date.now();
        this.secondsElapsed = 0;
        
        // Show tracker UI
        const trackerUI = document.getElementById('live-tracker-status');
        if (trackerUI) {
            trackerUI.style.display = 'flex';
            document.getElementById('active-platform-name').innerText = platform;
        }

        // Open the social media in a new tab
        window.open(url, '_blank');

        // Start local timer
        this.timerInterval = setInterval(() => {
            this.secondsElapsed++;
            const minutes = Math.floor(this.secondsElapsed / 60);
            const seconds = this.secondsElapsed % 60;
            const timeStr = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            if (document.getElementById('live-timer')) {
                document.getElementById('live-timer').innerText = timeStr;
            }
        }, 1000);
        
        console.log(`Tracking started for ${platform}`);
    }

    async stopTracking() {
        if (!this.activePlatform) return;

        clearInterval(this.timerInterval);
        const totalSeconds = this.secondsElapsed;
        const platform = this.activePlatform;

        // Reset UI
        const trackerUI = document.getElementById('live-tracker-status');
        if (trackerUI) trackerUI.style.display = 'none';

        // Send to backend
        const formData = new FormData();
        formData.append('platform', platform);
        formData.append('seconds', totalSeconds);

        try {
            const response = await fetch('save_session.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.success) {
                alert(`Logged ${Math.ceil(totalSeconds / 60)} minutes for ${platform}`);
                location.reload(); // Refresh to update charts
            }
        } catch (error) {
            console.error('Error saving session:', error);
        }

        this.activePlatform = null;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.tracker = new LiveTracker();
});
