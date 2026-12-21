async function priceCategory(url){
    const response = await fetch(url,{ 
        method: 'GET',
        headers: {'ContentType' : 'application/json'}
    })

    return response
}

const MAX = 10;
    const dropdown = document.getElementById('colour-dropdown');
    const cat_dropdown = document.getElementById('category');
    const boxes = [...document.querySelectorAll('.colour-checkbox')];
    const colour_counter = document.getElementById('colour-count');
    const postBtn = document.getElementById('post-btn'); // add this id to your submit button
    
    document.addEventListener('DOMContentLoaded', () => {
        //Checkbox check
        const count = dropdown.querySelectorAll('input[type="checkbox"]:checked').length;
        colour_counter.innerHTML = count
        //Category check
        
        document.getElementById('image').addEventListener('change', function () {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById('preview')
                img.src = e.target.result
                img.classList.toggle('hidden', false);
            }
            reader.readAsDataURL(this.files[0])
        });
               
        addEventListener('change', (e) => {
            if(dropdown.contains(e.target)){
                const count = dropdown.querySelectorAll('input[type="checkbox"]:checked').length;
                colour_counter.innerHTML = count
                return
            }

            if(cat_dropdown.contains(e.target)){
                const url = cat_dropdown.querySelector('input[type="radio"]:checked').dataset.url
                priceCategory(url)
                .then(response =>{
                    if(!response.ok){
                        return new Error('Failed category input: bomboclaaat');
                    }
                    return response.json()
                })
                .then(data => {

                    cat_dropdown.querySelector('#category_type').innerHTML = data['category']
                    cat_dropdown.querySelector('#category_prices').innerHTML = `:Between Ksh${data['min']} - Ksh${data['max']}`
                })
                
            }
        
        })
        const url = cat_dropdown.querySelector('input[type="radio"]:checked').dataset.url
            priceCategory(url)
            .then(response =>{
                if(!response.ok){
                    return new Error('Failed category input: bomboclaaat');
                }
                return response.json()
            })
            .then(data => {

                cat_dropdown.querySelector('#category_type').innerHTML = data['category']
                cat_dropdown.querySelector('#category_prices').innerHTML = `:Between Ksh${data['min']} - Ksh${data['max']}`
            })


    })

    // close on outside click or Escape
    document.addEventListener('click', e => {
        if (dropdown.open && !dropdown.contains(e.target)) dropdown.open = false;
        if (cat_dropdown.open && !cat_dropdown.contains(e.target)) cat_dropdown.open = false;
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && dropdown.open) dropdown.open = false;
        if (e.key === 'Escape' && cat_dropdown.open) cat_dropdown.open = false;        
        
    });
