document.addEventListener("DOMContentLoaded", function () {
  // Initialize banner swiper
  const bannerSwiper = new Swiper(".promo-banner__swiper", {
    slidesPerView: 1,
    spaceBetween: 0,
    loop: true,
    // autoplay: {
    //     delay: 5000,
    //     disableOnInteraction: false,
    // },
    effect: "fade",
    fadeEffect: {
      crossFade: true,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    // Принудительно устанавливаем размеры слайдов
    width: null,
    height: null,
    allowTouchMove: true,
    grabCursor: true,
  });

  // Initialize games swiper
  const gamesSwiper = new Swiper(".games-section__swiper", {
    slidesPerView: "auto",
    spaceBetween: 20,
    freeMode: true,
    navigation: {
      nextEl: ".games-section__nav-next",
      prevEl: ".games-section__nav-prev",
    },
    breakpoints: {
      320: {
        slidesPerView: 2,
        spaceBetween: 15,
      },
      768: {
        slidesPerView: 4,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 6,
        spaceBetween: 20,
      },
    },
  });

  // Initialize providers swiper
  const providersSwiper = new Swiper(".providers-slider", {
    loop: true,
    slidesPerView: "auto",
    spaceBetween: 20,
    centeredSlides: false,
    loopAdditionalSlides: 2,
    navigation: {
      nextEl: ".providers-next",
      prevEl: ".providers-prev",
    },
    breakpoints: {
      320: {
        slidesPerView: 2,
        spaceBetween: 15,
      },
      768: {
        slidesPerView: 4,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 7,
        spaceBetween: 20,
      },
    },
  });

  // Mobile menu toggle
  const mobileMenuToggle = document.querySelector(".mobile-menu-toggle");
  const sidebar = document.querySelector(".sidebar");

  if (mobileMenuToggle && sidebar) {
    mobileMenuToggle.addEventListener("click", function () {
      sidebar.classList.toggle("open");
      mobileMenuToggle.classList.toggle("active");
    });

    document.addEventListener("click", function (e) {
      if (!sidebar.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
        sidebar.classList.remove("open");
        mobileMenuToggle.classList.remove("active");
      }
    });
  }

  // Image preview functionality
  const fileInput = document.getElementById("slotImage");
  const imagePreview = document.getElementById("imagePreview");
  const previewImg = document.getElementById("previewImg");
  const removeImageBtn = document.getElementById("removeImage");
  const fileUploadText = document.querySelector(".file-upload-text");

  if (fileInput) {
    fileInput.addEventListener("change", function (e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          previewImg.src = e.target.result;
          imagePreview.style.display = "block";
          fileUploadText.textContent = file.name;
        };
        reader.readAsDataURL(file);
      }
    });
  }

  if (removeImageBtn) {
    removeImageBtn.addEventListener("click", function () {
      fileInput.value = "";
      imagePreview.style.display = "none";
      fileUploadText.textContent = "Choose Slot Image";
    });
  }

  // Add Slot Form Handler
  const addSlotForm = document.getElementById("addSlotForm");
  const formMessage = document.getElementById("formMessage");

  if (addSlotForm) {
    addSlotForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const slotName = document.getElementById("slotName").value.trim();
      const slotImage = document.getElementById("slotImage").files[0];

      if (!slotName) {
        showMessage("Please enter a slot name", "error");
        return;
      }

      if (!slotImage) {
        showMessage("Please select an image", "error");
        return;
      }

      const submitBtn = addSlotForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = "Adding...";
      submitBtn.disabled = true;

      // Create FormData for file upload
      const formData = new FormData();
      formData.append("action", "add_slot");
      formData.append("slot_name", slotName);
      formData.append("slot_image", slotImage);
      formData.append("nonce", ajax_object.nonce);

      fetch(ajax_object.ajax_url, {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showMessage(data.data.message, "success");
            addSlotForm.reset();
            imagePreview.style.display = "none";
            fileUploadText.textContent = "Choose Slot Image";
            setTimeout(() => location.reload(), 1500);
          } else {
            showMessage(data.data || "Error adding slot", "error");
          }
        })
        .catch((error) => {
          showMessage("Network error occurred", "error");
        })
        .finally(() => {
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
        });
    });
  }

  function showMessage(message, type) {
    if (formMessage) {
      formMessage.textContent = message;
      formMessage.className = "form-message " + type;
      formMessage.style.display = "block";

      setTimeout(() => {
        formMessage.style.display = "none";
      }, 5000);
    } else {
      alert(message);
    }
  }
});

// Global function for onclick handlers
function deleteSlot(postId) {
  if (confirm("Are you sure you want to delete this slot?")) {
    const button = document.querySelector(`[onclick="deleteSlot(${postId})"]`);
    if (button) {
      button.textContent = "×";
      button.disabled = true;

      const formData = new FormData();
      formData.append("action", "delete_slot");
      formData.append("post_id", postId);
      formData.append("nonce", ajax_object.nonce);

      fetch(ajax_object.ajax_url, {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            const gameCard = button.closest(".swiper-slide");
            if (gameCard) {
              gameCard.style.opacity = "0";
              setTimeout(() => {
                gameCard.remove();
                // Refresh page to update slider
                location.reload();
              }, 300);
            }
          } else {
            alert(data.data || "Error deleting slot");
            button.textContent = "×";
            button.disabled = false;
          }
        })
        .catch((error) => {
          alert("Network error occurred");
          button.textContent = "×";
          button.disabled = false;
        });
    }
  }
}
