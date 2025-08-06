function selectOption(el, group) {
  // Buang border pada semua dlm group itu dulu
  document.querySelectorAll("img[data-group='"+group+"']").forEach(img=>{
    img.classList.remove("gold-border");
  });
  // Highlight pilihan user
  el.classList.add("gold-border");
  choices[group] = el.getAttribute('data-val');

  // Auto-scroll ke pilihan seterusnya
  let nextSection = null;
  if(group === 'dress') {
    // scroll ke bahagian Bridal
    nextSection = el.parentElement.parentElement.nextElementSibling;
  } else if(group === 'bridal') {
    // scroll ke bahagian Catering
    nextSection = el.parentElement.parentElement.nextElementSibling;
  }
  if(nextSection) {
    window.scrollTo({ top: nextSection.offsetTop - 80, behavior: 'smooth' });
  }
}
