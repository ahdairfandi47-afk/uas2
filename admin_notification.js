// ============================================
// FILE: admin_notification.js
// FUNGSI: Notifikasi real-time untuk admin
// ============================================

// ===== VARIABEL =====
let lastCheckTime = Math.floor(Date.now() / 1000);
let checkInterval = null;
let isFirstLoad = true;

// ===== 1. INISIALISASI =====
document.addEventListener('DOMContentLoaded', function() {
    // Cek notifikasi setiap 5 detik (lebih cepat)
    checkInterval = setInterval(checkNewOrders, 5000);
    
    // Cek pertama kali setelah 1 detik
    setTimeout(function() {
        checkNewOrders();
        isFirstLoad = false;
    }, 1000);
    
    console.log('🔔 Notifikasi admin aktif!');
});

// ===== 2. CEK PESANAN BARU =====
function checkNewOrders() {
    fetch('check_new_orders.php?last_check=' + lastCheckTime + '&t=' + Date.now())
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update badge
                updateBadges(data);
                
                // Update timestamp
                const lastCheckText = document.getElementById('lastCheckText');
                if (lastCheckText) {
                    const now = new Date();
                    lastCheckText.textContent = '🔄 ' + now.toLocaleTimeString('id-ID');
                }
                
                // Jika ada notifikasi dari session (pesanan baru)
                if (data.admin_notification) {
                    handleAdminNotification(data.admin_notification);
                }
                
                // Jika ada pesanan baru
                if (data.new_orders > 0 && !isFirstLoad) {
                    handleNewOrders(data);
                }
                
                // Update lastCheckTime
                if (data.timestamp) {
                    lastCheckTime = data.timestamp;
                }
            }
        })
        .catch(error => {
            console.log('Error checking orders:', error);
        });
}

// ===== 3. UPDATE BADGE =====
function updateBadges(data) {
    // Badge di sidebar (Pesanan)
    const pendingBadge = document.getElementById('pendingBadge');
    if (pendingBadge) {
        pendingBadge.textContent = data.total_pending || 0;
        if (data.total_pending === 0) {
            pendingBadge.style.display = 'none';
        } else {
            pendingBadge.style.display = 'inline-block';
        }
    }
    
    // Badge di bell
    const notifBadge = document.getElementById('notifBadge');
    if (notifBadge) {
        notifBadge.textContent = data.total_pending || 0;
        if (data.total_pending === 0) {
            notifBadge.classList.add('hidden');
        } else {
            notifBadge.classList.remove('hidden');
            // Animasi ring
            notifBadge.classList.add('ringing');
            setTimeout(() => {
                notifBadge.classList.remove('ringing');
            }, 500);
        }
    }
    
    // Statistik
    const totalPending = document.getElementById('totalPending');
    if (totalPending) totalPending.textContent = data.total_pending || 0;
    
    const totalToday = document.getElementById('totalToday');
    if (totalToday) totalToday.textContent = data.total_today || 0;
    
    const totalOrders = document.getElementById('totalOrders');
    if (totalOrders) totalOrders.textContent = data.total_orders || 0;
}

// ===== 4. HANDLE NOTIFIKASI DARI SESSION =====
function handleAdminNotification(notification) {
    if (!notification) return;
    
    if (notification.type === 'new_order') {
        // Tampilkan toast besar
        const message = `🔔 PESANAN BARU!\n📋 ${notification.order_number}\n👤 ${notification.customer_name}\n💰 Rp ${Number(notification.total).toLocaleString('id-ID')}`;
        
        showToast(message, 'success');
        
        // Play sound
        playNotificationSound();
        
        // Animasi bell
        const bell = document.getElementById('notificationBell');
        if (bell) {
            bell.style.animation = 'none';
            setTimeout(() => {
                bell.style.animation = 'ring 0.5s ease 3';
            }, 10);
        }
        
        // Auto refresh setelah 3 detik
        setTimeout(() => {
            location.reload();
        }, 3000);
    }
}

// ===== 5. HANDLE PESANAN BARU =====
function handleNewOrders(data) {
    // Animasi bell
    const bell = document.getElementById('notificationBell');
    if (bell) {
        bell.style.animation = 'none';
        setTimeout(() => {
            bell.style.animation = 'ring 0.5s ease 3';
        }, 10);
    }
    
    // Tampilkan toast
    let message = `🔔 ${data.new_orders} pesanan baru!`;
    if (data.last_customer) {
        message += `\n👤 ${data.last_customer}`;
    }
    if (data.last_order_number) {
        message += `\n📋 ${data.last_order_number}`;
    }
    if (data.last_total) {
        message += `\n💰 Rp ${Number(data.last_total).toLocaleString('id-ID')}`;
    }
    
    showToast(message, 'success');
    playNotificationSound();
}

// ===== 6. SHOW TOAST =====
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    
    if (!toast || !toastMessage) return;
    
    toastMessage.innerHTML = message.replace(/\n/g, '<br>');
    
    // Atur warna
    const colors = {
        success: 'rgba(46, 204, 113, 0.95)',
        error: 'rgba(231, 76, 60, 0.95)',
        warning: 'rgba(245, 200, 66, 0.95)',
        info: 'rgba(52, 152, 219, 0.95)'
    };
    toast.style.background = colors[type] || colors.success;
    
    toast.classList.add('show');
    toast.classList.add('toast-popup');
    
    setTimeout(() => {
        toast.classList.remove('show');
        toast.classList.remove('toast-popup');
    }, 8000);
}

// ===== 7. CLOSE TOAST =====
function closeToast() {
    const toast = document.getElementById('toast');
    if (toast) {
        toast.classList.remove('show');
        toast.classList.remove('toast-popup');
    }
}

// ===== 8. PLAY NOTIFICATION SOUND =====
function playNotificationSound() {
    try {
        // Buat suara bip sederhana
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        
        gainNode.gain.setValueAtTime(0.5, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.5);
        
        // Bip kedua
        setTimeout(() => {
            const osc2 = audioContext.createOscillator();
            const gain2 = audioContext.createGain();
            osc2.connect(gain2);
            gain2.connect(audioContext.destination);
            osc2.frequency.value = 1000;
            osc2.type = 'sine';
            gain2.gain.setValueAtTime(0.3, audioContext.currentTime);
            gain2.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
            osc2.start(audioContext.currentTime);
            osc2.stop(audioContext.currentTime + 0.3);
        }, 200);
    } catch(e) {
        // Audio tidak didukung, skip
    }
}

// ===== 9. REFRESH MANUAL =====
function manualRefresh() {
    showToast('🔄 Memuat ulang data...', 'info');
    setTimeout(() => {
        location.reload();
    }, 500);
}

// ===== 10. STOP/START NOTIFICATION =====
function stopNotifications() {
    if (checkInterval) {
        clearInterval(checkInterval);
        checkInterval = null;
        showToast('🔕 Notifikasi dimatikan', 'info');
    }
}

function startNotifications() {
    if (!checkInterval) {
        checkInterval = setInterval(checkNewOrders, 5000);
        showToast('🔔 Notifikasi diaktifkan', 'info');
    }
}

// ===== EXPOSE FUNCTIONS =====
window.startNotifications = startNotifications;
window.stopNotifications = stopNotifications;
window.manualRefresh = manualRefresh;
window.closeToast = closeToast;