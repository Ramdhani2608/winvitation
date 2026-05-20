import { util } from "../../common/util.js";

export const reservation = (function () {
    let form = null;
    let button = null;
    let photoInput = null;
    let photoPreview = null;

    const getValue = function (id) {
        const element = document.getElementById(id);
        return element && element.value ? element.value.trim() : "";
    };

    const notify = function (message, type = "warning") {
        if (util && util.notify) {
            util.notify(message)[type]();
            return;
        }

        alert(message);
    };

    const setLoading = function (isLoading) {
        if (!button) {
            return;
        }

        button.disabled = isLoading;
        button.innerHTML = isLoading
            ? '<i class="fa-solid fa-spinner fa-spin me-2"></i>Mengirim...'
            : "Kirim Reservasi";
    };

    const previewPhoto = function () {
        if (!photoInput || !photoPreview) {
            return;
        }
        const file = photoInput.files[0];

        if (!file) {
            photoPreview.src = "";
            photoPreview.classList.add("d-none");

            return;
        }

        if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
            notify("Foto harus JPG, PNG, atau WEBP.");
            photoInput.value = "";
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            notify("Ukuran foto maksimal 2MB.");
            photoInput.value = "";
            return;
        }

        photoPreview.src = URL.createObjectURL(file);
        photoPreview.classList.remove("d-none");

    };

    const validate = function () {
        const nama = getValue("reservation-name");
        const noHp = getValue("reservation-phone");
        const alamat = getValue("reservation-address");
        const keterangan = getValue("reservation-status");

        if (nama.length === 0) {
            notify("Guest name is required.");
            return false;
        }

        if (noHp.length === 0) {
            notify("Phone number is required.");
            return false;
        }

        if (!/^[0-9+\-\s]{10,15}$/.test(noHp)) {
            notify("Invalid phone number.");
            return false;
        }

        if (alamat.length === 0) {
            notify("Address is required.");
            return false;
        }

        if (keterangan.length === 0 || keterangan === "0") {
            notify("Please select attendance status.");
            return false;
        }

        return true;
    };

    const send = async function (event) {
        event.preventDefault();

        if (!validate()){
             return;
        }
        setLoading(true);

        const formData = new FormData();
        formData.append("nama_tamu", getValue("reservation-name"));
        formData.append("no_hp", getValue("reservation-phone"));
        formData.append("alamat", getValue("reservation-address"));
        formData.append("keterangan", getValue("reservation-status"));

        if (photoInput && photoInput.files && photoInput.files[0]) {
            formData.append("foto", photoInput.files[0]);
        }

        try {
            const tokenElement = document.querySelector(
                'meta[name="csrf-token"]',
            );

            const response = await fetch("/api/v2/reservation", {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": tokenElement
                        ? tokenElement.getAttribute("content")
                        : "",
                },
                body: formData,
            });

            const result = await response.json();

            if (!response.ok) {
                notify(result.message || "Reservation failed to send.");
                return;
            }

            localStorage.setItem("guest_uuid", result.guest_uuid || "");
            localStorage.setItem("guest_name", getValue("reservation-name"));

         notify("Reservation successfully sent.", "success");

         const reservationSection = document.getElementById("reservation");

         if (reservationSection) {
             reservationSection.classList.add("d-none");
         }

         const reservationNav = document.getElementById("nav-reservation");

         if (reservationNav) {
             reservationNav.classList.add("d-none");
         }

         const commentSection = document.getElementById("comment");

         if (commentSection) {
             commentSection.classList.remove("d-none");
         }

         const commentNav = document.getElementById("nav-comment");

         if (commentNav) {
             commentNav.classList.remove("d-none");
         }

         const commentName = document.getElementById("form-name");

         if (commentName) {
             commentName.value = getValue("reservation-name");
         }

         const commentPresence = document.getElementById("form-presence");

         if (commentPresence) {
             commentPresence.value =
                 getValue("reservation-status") === "hadir" ? "1" : "2";
         }

         const commentMessage = document.getElementById("form-comment");

         if (commentMessage) {
             commentMessage.value = getValue("reservation-message");
         }

            form.reset();

            if (photoPreview) {
                photoPreview.src = "";
                photoPreview.classList.add("d-none");
            }

            document.dispatchEvent(
                new CustomEvent("undangan.reservation.success", {
                    detail: result,
                }),
            );
        } catch (error) {
            notify("An error occurred while sending the reservation.");
            console.error(error);
        } finally {
            setLoading(false);
        }
    };

    const init = function () {
        form = document.getElementById("reservation-form");
        button = document.getElementById("reservation-submit");
        photoInput = document.getElementById("reservation-photo");
        photoPreview = document.getElementById("reservation-photo-preview");

        if (!form) {
            return;
        }

        form.addEventListener("submit", send);

        if (photoInput) {
            photoInput.addEventListener("change", previewPhoto);
        }
    };

    return {
        init: init,
        send: send,
    };
})();
