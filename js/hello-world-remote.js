(function (Drupal, once) {
  'use strict';

  Drupal.behaviors.helloWorldRemote = {
    attach: function (context, settings) {
      once('helloWorldToggleInit', '#hello-world-toggle', context).forEach(function (button) {
        button.addEventListener('click', function (e) {
          e.preventDefault();
          
          const wrapper = document.querySelector('.hello-world-remote-wrapper');
          if (wrapper) {
            wrapper.classList.toggle('toggled-style');
          }
        });
      });
    }
  };

})(Drupal, once);
