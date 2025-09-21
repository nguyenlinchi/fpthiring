document.querySelectorAll(".faq-question").forEach(button => {
  button.addEventListener("click", () => {
    const faqItem = button.parentElement;

    // Toggle câu hỏi hiện tại
    faqItem.classList.toggle("active");

    // Đóng các câu hỏi khác
    document.querySelectorAll(".faq-item").forEach(item => {
      if (item !== faqItem) {
        item.classList.remove("active");
      }
    });
  });
});
