// Fitur pencarian sekolah
$(document).ready(function() {
    $('#searchInput').on('keyup', function() {
        let searchText = $(this).val().toLowerCase();
        
        $('#schoolList a').each(function() {
            let schoolName = $(this).text().toLowerCase();
            
            if (schoolName.includes(searchText)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Toggle Sidebar
    $("#toggleSidebar").click(function() {
        $(".sidebar").toggleClass("hide");
        $(".content").toggleClass("expanded");
       
        
        // Jika sidebar disembunyikan, pindahkan tombol ke pojok kiri
        if ($(".sidebar").hasClass("hide")) {
            $(this).css("left", "15px");
        } else {
            $(this).css("left", "225px");
        }
    });
});