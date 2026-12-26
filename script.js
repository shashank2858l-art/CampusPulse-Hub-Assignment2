document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("pulseForm");
    if (!form) return;

    const meterBar = document.getElementById("meterBar");
    const meterPct = document.getElementById("meterPct");
    const errEl = document.getElementById("pulseError");
    const usnInput = document.getElementById("usn");

    const requiredChecks = [
        () => document.getElementById("name").value.trim().length >= 2,
        () => /^[A-Z0-9]{6,12}$/.test(usnInput.value.trim().toUpperCase()),
        () => !!document.getElementById("dob").value,
        () => !!document.querySelector('input[name="gender"]:checked'),
        () => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(document.getElementById("email").value.trim()),
        () => /^[0-9]{10}$/.test(document.getElementById("mobile").value.trim()),
        () => document.getElementById("address").value.trim().length >= 5,
        () => !!document.querySelector('input[name="course"]:checked'),
        () => !!document.querySelector('input[name="semester"]:checked')
    ];

    const updateMeter = () => {
        const done = requiredChecks.filter(fn => fn()).length;
        const pct = Math.round((done / requiredChecks.length) * 100);
        meterBar.style.width = `${pct}%`;
        meterPct.textContent = `${pct}%`;
    };

    usnInput.addEventListener("input", () => {
        usnInput.value = usnInput.value.toUpperCase();
        updateMeter();
    });

    form.querySelectorAll(".track").forEach(el => {
        el.addEventListener("input", updateMeter);
        el.addEventListener("change", updateMeter);
    });

    form.addEventListener("submit", (e) => {
        errEl.textContent = "";
        const messages = [
            "Enter your full name (at least 2 characters).",
            "Enter a valid USN (6–12 letters/digits).",
            "Pick your Date of Birth.",
            "Choose your Gender.",
            "Enter a valid Email address.",
            "Enter a 10-digit Mobile number.",
            "Enter your Current Address.",
            "Select your Branch chip.",
            "Select your Semester chip."
        ];
        for (let i = 0; i < requiredChecks.length; i++) {
            if (!requiredChecks[i]()) {
                errEl.textContent = messages[i];
                e.preventDefault();
                return;
            }
        }
    });

    form.addEventListener("reset", () => {
        setTimeout(() => {
            errEl.textContent = "";
            updateMeter();
        }, 0);
    });

    updateMeter();
});
