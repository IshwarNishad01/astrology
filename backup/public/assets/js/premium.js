
(function(){
  'use strict';
  document.addEventListener('DOMContentLoaded',function(){
    var sections=document.querySelectorAll('.as_reveal');
    if('IntersectionObserver' in window){
      var observer=new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
          if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}
        });
      },{threshold:.08,rootMargin:'0px 0px -35px 0px'});
      sections.forEach(function(el){observer.observe(el);});
    }else{sections.forEach(function(el){el.classList.add('is-visible');});}
    document.querySelectorAll('[data-current-year]').forEach(function(el){el.textContent=new Date().getFullYear();});
  });
})();
