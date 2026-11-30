
         // Get references to HTML elements
        var searchInput = document.getElementById("searchInput");
    var productContainer = document.getElementById("productContainer");

    // Initialize the array of products for the desktop view
    var products = <?php echo json_encode($product_details); ?>;

    // Function to filter and update products based on the search input for the desktop view
    function filterProducts() {
        var searchTerm = searchInput.value.toLowerCase();
        var filteredProducts = products.filter(function (product) {
            return product.product_name.toLowerCase().includes(searchTerm);
        });

        // Update the product container with filtered products for the desktop view
        updateProductContainer(filteredProducts);
    }

    // Function to update the product container with filtered products for the desktop view
    function updateProductContainer(filteredProducts) {
        productContainer.innerHTML = ""; // Clear existing content

        // Create and append product cards for filtered products in the desktop view
        filteredProducts.forEach(function (product) {
            var card = document.createElement("div");
card.classList.add("col-lg-3", "card");

            // Add product content to the card
            card.innerHTML = `
                <a href="<?php echo base_url(); ?>Home/view_product/${product.id}" style="text-decoration:none;">
                    <img src="<?php echo base_url('assets/uploads/product_images/'); ?>${product.product_image}" alt="${product.product_name}" style="width:238px;height:238px" >
                    <h6>${product.product_name}</h6>
                </a>`;

            // Append the card to the product container for the desktop view
            productContainer.appendChild(card);
        });
    }

    // Add an input event listener to the search input for the desktop view
    searchInput.addEventListener("input", filterProducts);

    // Initialize the product container for the desktop view with all products
    updateProductContainer(products);
         </script>
        <script>
         // Get the modal
         var modal = document.getElementById("myModal");
         
         // Get the button that opens the modal
         var btn = document.getElementById("myBtn");
         // Get the <span> element that closes the modal
         var span = document.getElementsByClassName("close")[0];
         
         // When the user clicks on the button, open the modal
         btn.onclick = function() {
          modal.style.display = "block";
         }
         
         // When the user clicks on <span> (x), close the modal
         span.onclick = function() {
          modal.style.display = "none";
         }
         
         // When the user clicks anywhere outside of the modal, close it
         window.onclick = function(event) {
          if (event.target == modal) {
            modal.style.display = "none";
          }
         } 
        // Get references to HTML elements
            var searchButtons = document.querySelectorAll(".search-button");
            var searchModal = document.getElementById("searchModal");
            var searchClose = document.getElementById("searchClose");
            var searchInputModal = document.getElementById("searchInputModal");
            
            // Function to open the search modal
            function openSearchModal() {
                searchModal.style.display = "block";
            }
            
            // Function to close the search modal
            function closeSearchModal() {
                searchModal.style.display = "none";
            }
            
            // Event listeners to open the search modal when a search-button is clicked
            searchButtons.forEach(function (button) {
                button.addEventListener("click", function(event) {
                    event.preventDefault(); // Prevent the default link behavior
                    openSearchModal();
                });
            });
            
            // Event listener to close the search modal when the close button is clicked
            searchClose.addEventListener("click", closeSearchModal);
            
            // Event listener to close the search modal when clicking outside of it
            window.addEventListener("click", function (event) {
                if (event.target === searchModal) {
                    closeSearchModal();
                }
            });
            
            var searchInputModal = document.getElementById("searchInputModal");
    var productContainerMobile = document.getElementById("productContainerPhone");

    // Initialize the array of products for the mobile view
    var productsMobile = <?php echo json_encode($product_details); ?>;

    // Function to filter and update products based on the search input for the mobile view
    function filterProductsMobile() {
        var searchTerm = searchInputModal.value.toLowerCase();
        var filteredProducts = productsMobile.filter(function (product) {
            return product.product_name.toLowerCase().includes(searchTerm);
        });

        // Update the product container with filtered products for the mobile view
        updateProductContainerMobile(filteredProducts);
    }

    // Function to update the product container with filtered products for the mobile view
    function updateProductContainerMobile(filteredProducts) {
        productContainerMobile.innerHTML = ""; // Clear existing content

        // Create and append product cards for filtered products in the mobile view
        filteredProducts.forEach(function (product) {
            var card = document.createElement("div");
            card.classList.add("card");

            // Add product content to the card
            card.innerHTML = `
                <a href="<?php echo base_url(); ?>Home/view_product/${product.id}" style="text-decoration:none;">
                    <img src="<?php echo base_url('assets/uploads/product_images/'); ?>${product.product_image}" alt="${product.product_name}" style="width:100%">
                    <p style="color:black; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 10ch;">${product.product_name}</p>
                </a>`;

            // Append the card to the product container for the mobile view
            productContainerMobile.appendChild(card);
        });
    }

    // Add an input event listener to the search input for the mobile view
    searchInputModal.addEventListener("input", filterProductsMobile);

    // Initialize the product container for the mobile view with all products
    updateProductContainerMobile(productsMobile);