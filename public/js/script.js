var open = document.querySelector('header button.open');
var close = document.querySelector('header button.close');
var nav = document.querySelector('header nav.navbar-mobile');
open.addEventListener('click', function() {
    nav.style.transition = "all .3s linear";
    nav.style.display = "flex";
})
close.addEventListener('click', function() {
        nav.style.display = "none";
    })
var navbar = document.querySelector('header div.navbar')
window.addEventListener('scroll', function(){
    if(window.scrollY > 0){navbar.classList.add('fixed')}
    else{navbar.classList.remove('fixed')}
})

function change() {
    let results = Array.from(document.querySelectorAll('.result > div'));
    let checkboxes = Array.from(document.querySelectorAll('.checkbox label'));
    // Hide all results
    results.forEach(function(result) {
      result.style.display = 'none';
    });
    checkboxes.forEach(function(checkb) {
      checkb.classList.remove('filterChecked');
    });
    // Filter results to only those that meet ALL requirements:
    Array.from(document.querySelectorAll('.filter input[rel]:checked'), function(input) {
        const attrib = input.getAttribute('rel');
        input.parentElement.classList.add('filterChecked');
        results = results.filter(function(result) {
            return result.classList.contains(attrib);
        });
    });
    // Show those filtered results:
    results.forEach(function(result) {
        result.style.display = 'flex';
    });
}
change();


// var openbtn = document.querySelector('header button.open');
// var close = document.querySelector('header button.close');
// var navbar = document.querySelector('header nav.navbar');
// openbtn.addEventListener('click', function() {
//     navbar.style.transition = "all .3s linear";
//     navbar.style.transform = "translate(0px)";
//     navbar.style.opacity = 1;
// })
// close.addEventListener('click', function() {
//         navbar.style.transition = "all .3s linear";
//         navbar.style.transform = "translate(300px)";
//         navbar.style.opacity = 0;
//     })

// Gestionnaire de sous-menus pour navigation
(function() {
    'use strict';
    
    // Sélectionner tous les éléments li qui contiennent des sous-menus
    const menuItems = document.querySelectorAll('.menu-list li');
    
    // Fonction pour fermer tous les sous-menus
    function closeAllSubmenus(except = null) {
        menuItems.forEach(item => {
            if (item !== except) {
                item.classList.remove('active');
                const submenu = item.querySelector(':scope > .submenu');
                if (submenu) {
                    submenu.style.display = 'none';
                }
            }
        });
    }
    
    // Fonction pour basculer l'affichage d'un sous-menu
    function toggleSubmenu(item) {
        const submenu = item.querySelector(':scope > .submenu');
        
        if (!submenu) return;
        
        const isActive = item.classList.contains('active');
        
        // Fermer tous les sous-menus du même niveau
        const parent = item.parentElement;
        const siblings = parent.querySelectorAll(':scope > li');
        siblings.forEach(sibling => {
            if (sibling !== item) {
                sibling.classList.remove('active');
                const siblingSubmenu = sibling.querySelector(':scope > .submenu');
                if (siblingSubmenu) {
                    siblingSubmenu.style.display = 'none';
                }
            }
        });
        
        // Basculer l'état actuel
        if (isActive) {
            item.classList.remove('active');
            submenu.style.display = 'none';
        } else {
            item.classList.add('active');
            submenu.style.display = 'block';
        }
    }
    
    // Ajouter les écouteurs d'événements
    menuItems.forEach(item => {
        const link = item.querySelector(':scope > a');
        const submenu = item.querySelector(':scope > .submenu');
        
        if (submenu && link) {
            // Empêcher le comportement par défaut si le lien a un sous-menu
            link.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleSubmenu(item);
            });
        }
    });
    
    // Fermer les sous-menus si on clique en dehors
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.menu-list')) {
            closeAllSubmenus();
        }
    });
    
    // Initialiser : masquer tous les sous-menus sauf ceux déjà actifs
    menuItems.forEach(item => {
        const submenu = item.querySelector(':scope > .submenu');
        if (submenu && !item.classList.contains('active')) {
            submenu.style.display = 'none';
        }
    });
    
})();