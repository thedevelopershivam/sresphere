document.getElementById("menu-toggle").addEventListener("click", () => {
  document.getElementById("sliding-menu").style.left = 0;
});

document.getElementById("close_sliding_menu").addEventListener("click", () => {
  document.getElementById("sliding-menu").style.left = -120 + "%";
});

var swiper = new Swiper(".mySwiper", {
  slidesPerView: 1,
  spaceBetween: 1,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  autoplay: {
    delay: 3000, // Time in milliseconds (3 seconds)
    disableOnInteraction: false, // Keeps autoplay active even after user interaction
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    1024: {
      slidesPerView: 3,
      spaceBetween: 50,
    },
  },
});

function showCard(e) {
  if (e.children[1].classList.contains("hidden")) {
    e.children[1].classList.remove("hidden");
    e.children[0].children[1].style.transform = "rotateX(180deg)";
  } else {
    e.children[1].classList.add("hidden");
    e.children[0].children[1].style.transform = "rotateX(0deg)";
  }
}


function bookNowModal(e) {
  const modal = e.parentElement.children[1];
  $("p.text-green-600").hide();
  modal.classList.add("flex");
  modal.classList.remove("hidden");
}

function closeModal(e) {
  const modal = e.parentElement;
  modal.classList.add("hidden");
  modal.classList.remove("flex");
}

// $("form").on("submit", function (e) {
//   e.preventDefault();
//   const form = $(this)[0];
//   const formData = new FormData(form);

//   let isValid = true;
//   $(form)
//     .find("input[required], textarea[required]")
//     .each(function () {
//       if (!$(this).val().trim()) {
//         isValid = false;
//         $(this).next(".error-message").remove();
//         $(this).after(
//           "<span class='error-message' style='color:red;'>This field is required</span>"
//         );
//       } else {
//         $(this).next(".error-message").remove();
//       }
//     });

//   if (!isValid) return;


//   $.ajax({
//     url: "./backend/bookCourse.php",
//     type: "POST",
//     data: formData,
//     processData: false,
//     contentType: false,
//     success: function (response) {
//       console.log(response)
//       if (response === "1") {
//         $(form)
//           .before("<p class='text-green-600'>Thank you for booking.</p>");
//         form.reset();
//       } else {
//         alert("Something went wrong. Please try again.");
//       }
//     },
//     error: function (err) {
//       console.error(err);
//     },
//   });
// });
