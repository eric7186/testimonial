document.addEventListener('DOMContentLoaded', function () {
    var buttons = document.querySelectorAll('.free-consultation-btn');
    var phoneNumber = "9523145629"; // Phone number

    function isMobileDevice() {
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|Windows Phone/i.test(navigator.userAgent);
    }

    function formatPhoneNumber(str) {
        let cleaned = ('' + str).replace(/\D/g, '');
        let match = cleaned.match(/^(1|)?(\d{3})(\d{3})(\d{4})$/);
        if (match) {
            let intlCode = (match[1] ? '+1 ' : '');
            return [intlCode, '(', match[2], ') ', match[3], '-', match[4]].join('');
        }
        return str;
    }

    function showPhonePopup(number) {
        var existing = document.getElementById('phone-popup');
        if (existing) existing.remove();

        var formattedNumber = formatPhoneNumber(number);

        var popup = document.createElement('div');
        popup.id = 'phone-popup';
        popup.innerHTML = `
        <div class="popup-content">
          <span class="close-popup" style="cursor:pointer;float:right;font-size:1.5em;">&times;</span>
          <p style="margin-top:1em;">Call us for your free consultation:<br><strong>${formattedNumber}</strong></p>
        </div>
      `;
        document.body.appendChild(popup);

        document.querySelector('#phone-popup .close-popup').onclick = function () {
            popup.remove();
        };
    }

    // Attach the event listener to ALL buttons with the class
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            if (isMobileDevice()) {
                window.location.href = "tel:" + phoneNumber;
            } else {
                showPhonePopup(phoneNumber);
            }
        });
    });
});
