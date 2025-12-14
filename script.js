function validateForm() {
    const name = document.querySelector('input[name="name"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const phone = document.querySelector('input[name="phone"]').value.trim();
    const eventName = document.querySelector('input[name="event_name"]').value.trim();
    
    if (name.length < 3) {
        alert('Nama harus minimal 3 karakter!');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Format email tidak valid!');
        return false;
    }
    
    const phoneRegex = /^[0-9]{10,13}$/;
    if (!phoneRegex.test(phone)) {
        alert('Nomor HP harus 10-13 digit angka!');
        return false;
    }

    if (eventName.length < 5) {
        alert('Nama event harus diisi dengan benar!');
        return false;
    }
    
    const confirmMsg = `Konfirmasi pendaftaran:\n\nNama: ${name}\nEmail: ${email}\nNo HP: ${phone}\nEvent: ${eventName}\n\nApakah data sudah benar?`;
    return confirm(confirmMsg);
}

function searchTable() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const table = document.getElementById("participantTable");
    const tr = table.getElementsByTagName("tr");
    
    for (let i = 1; i < tr.length; i++) {
        const cells = tr[i].getElementsByTagName("td");
        let found = false;
        
        for (let j = 0; j < cells.length - 1; j++) {
            const cellText = cells[j].textContent || cells[j].innerText;
            if (cellText.toLowerCase().includes(filter)) {
                found = true;
                break;
            }
        }
        
        if (found) {
            tr[i].style.display = "";
            tr[i].style.animation = "highlight 0.5s";
            setTimeout(() => {
                tr[i].style.animation = "";
            }, 500);
        } else {
            tr[i].style.display = "none";
        }
    }
}

function confirmDelete() {
    return confirm("Apakah Anda yakin ingin menghapus peserta ini?");
}

const style = document.createElement('style');
style.textContent = `
    @keyframes highlight {
        0% { background-color: transparent; }
        50% { background-color: rgba(255, 215, 102, 0.3); }
        100% { background-color: transparent; }
    }
`;
document.head.appendChild(style);

document.getElementById('searchInput').addEventListener('focus', function() {
    this.parentElement.style.boxShadow = '0 0 0 3px rgba(0, 194, 203, 0.2)';
});

document.getElementById('searchInput').addEventListener('blur', function() {
    this.parentElement.style.boxShadow = 'none';
});

document.addEventListener('DOMContentLoaded', function() {
    console.log('🎉 Festival Registration System Loaded!');
    
    const firstInput = document.querySelector('input[name="name"]');
    if (firstInput) {
        setTimeout(() => {
            firstInput.focus();
        }, 500);
    }
});