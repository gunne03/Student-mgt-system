// Delete Confirmation
function confirmDelete(){
    return confirm("Are you sure you want to delete this student?");
}

// Image Preview
const imageInput = document.querySelector('input[name="image"]');

if(imageInput){

    imageInput.addEventListener('change', function(){

        const file = this.files[0];

        const previewImg = document.getElementById('previewImg');

        if(file){

            previewImg.src = URL.createObjectURL(file);

            previewImg.style.display = 'block';

        }

    });

}

// Live Search
const searchInput = document.getElementById('searchInput');

if(searchInput){

    searchInput.addEventListener('keyup', function(){

        const value = this.value.toLowerCase();

        const rows = document.querySelectorAll('.student-row');

        rows.forEach(row => {

            row.style.display =
                row.innerText.toLowerCase().includes(value)
                ? ''
                : 'none';

        });

    });

}
// Active Navbar
const currentPage = location.pathname.split("/").pop();

const navLinks = document.querySelectorAll('.nav-link');

navLinks.forEach(link => {

    if(link.getAttribute('href') === currentPage){

        link.classList.add('active');

    }

});
// Auto close Alert
setTimeout(() => {

    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(alert => {

        alert.style.display = 'none';

    });

}, 3000);

// Counter Animation
const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {

    const target = +counter.innerText;

    let count = 0;

    const increment = target / 50;

    const updateCounter = () => {

        count += increment;

        if(count < target){

            counter.innerText = Math.ceil(count);

            setTimeout(updateCounter, 20);

        }else{

            counter.innerText = target;

        }

    };

    updateCounter();

});