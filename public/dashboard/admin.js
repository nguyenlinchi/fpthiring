const allSideMenu = document.querySelectorAll('#sidebar .side-menu.top li a');

allSideMenu.forEach(item=> {
	const li = item.parentElement;

	item.addEventListener('click', function () {
		allSideMenu.forEach(i=> {
			i.parentElement.classList.remove('active');
		})
		li.classList.add('active');
	})
});

const menuBar=document.querySelector('#content nav .fa-solid.fa-bars');
const sidebar=document.getElementById('sidebar');

menuBar.addEventListener('click',function(){
    sidebar.classList.toggle('hide');
})
if(window.innerWidth<768){
    sidebar.classList.add('hide');



    const searchButton = document.querySelector('#content nav form .form-input button');
    const searchButtonIcon = document.querySelector('#content nav form .form-input button i'); // Chọn đúng phần tử <i>
    const searchForm = document.querySelector('#content nav form');
    
    searchButton.addEventListener('click', function (e) {
        if(window.innerWidth < 576) {
            e.preventDefault();
            searchForm.classList.toggle('show');
            if(searchForm.classList.contains('show')) {
                searchButtonIcon.classList.replace('fa-magnifying-glass', 'fa-xmark'); // Thay đổi lớp biểu tượng
            } else {
                searchButtonIcon.classList.replace('fa-xmark', 'fa-magnifying-glass'); // Đổi lại khi ẩn
            }
        }
    });
    





if(window.innerWidth < 768) {
	sidebar.classList.add('hide');
} else if(window.innerWidth > 576) {
	searchButtonIcon.classList.replace('bx-x', 'bx-search');
	searchForm.classList.remove('show');
}


window.addEventListener('resize', function () {
	if(this.innerWidth > 576) {
		searchButtonIcon.classList.replace('bx-x', 'bx-search');
		searchForm.classList.remove('show');
	}
})



const switchMode = document.getElementById('switch-mode');

switchMode.addEventListener('change', function () {
	if(this.checked) {
		document.body.classList.add('dark');
	} else {
		document.body.classList.remove('dark');
	}
})
}
function changeImg(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            document.querySelector('.thumbnail').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}


