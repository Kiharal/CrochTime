      //Replace cartRecord object on client side with server side session
//Implement safe fetch function
const csrfToken = document.querySelector('meta[name="csrf-token"]').content

async function UpdateCart(url, item, method=null){
    method = method ? method : 'POST'
const response = await fetch(url, {
    method: method,
    headers: {
        'Content-Type': 'application/json',
    'X-CSRF-TOKEN': csrfToken},
    body: JSON.stringify({'item_id': item})
})
return response
}

async function like(url, method = 'POST') {
    const res = await fetch(url, {
        method,
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
    });

    if (res.status === 401) {
        window.location.href = '/customer/login';
    }
    if (!res.ok) throw new Error(`Like failed: ${res.status}`);

    return res.json();
}
async function checkSession(){
    const response = await fetch('/check/cart', {
    method: 'GET',
    headers: {
        'Content-Type': 'application/json'}
    });
    return response
}

const checkoutBtn = document.getElementById('checkout');
//IF go to cart(Checkout) button is visible
document.addEventListener('DOMContentLoaded', () => {
    if(!checkoutBtn){
        return;
    }
    checkSession().
    then(response => {
        if(!response.ok){
            checkoutBtn.classList.toggle('hidden', true)

        }
        return response.json()
    }).
    then(
        data => {
            checkoutBtn.classList.toggle('hidden', !data[0])
        })

})

//determine if delete button is visible

//add and remove items to cart
document.addEventListener('click', function (event){
{
    //like feature
    const like_btn = event.target.closest('#likeBtn')
    if(like_btn){
        const url = like_btn.dataset.url
        const method = like_btn.getAttribute('aria-pressed') == 'true' ?  'DELETE' : 'POST'
        like(url, method)
        .then (data => {
            like_btn.setAttribute('aria-pressed', data.liked)
            like_btn.querySelector('#like_count').textContent = data.count >= 1000 ? (data.count / 1000).toFixed(1) + 'K' : data.count
        })
        .catch(console.error)
    }
    //To add an item
    /*
      To improve customer view speed work on the optimistic loading for the cart number
    */
   
    const addBtn = event.target.closest('#added');
    if(addBtn){
    const item_data = addBtn.dataset.item
    const url = addBtn.dataset.url
    UpdateCart(`${url}`, item_data)
    .then( response => {
        if(!response.ok){
        throw new Error('Imagine kuna error' + response.status)
        }
        return response.json()
    })
    .then(data => {

        addBtn.closest('article').querySelector('#item_count').classList.toggle('bg-yellow-600', data['qty'] >= 1)
        addBtn.closest('article').querySelector('#item_count').innerHTML = data['qty']
        checkoutBtn.classList.toggle('hidden', data['count']);
    })
    //.then(addBtn.closest('article').querySelector('#item_count').classList.toggle('bg-yellow-600', count > 0))
    
    
    return;
    }
    //To remove an item
    const rmvBtn = event.target.closest('#removed');
    if (rmvBtn){
    let item = rmvBtn.dataset.item;
    let url = rmvBtn.dataset.url;
    
    //Update the server side session
    //determine if remove button is visible

    UpdateCart(`${url}`, item)
    .then(response => {
        if(!response.ok){
        throw new Error('Yaani a negative error: ' + response.status)
        }
        return response.json()
    })
    .then( data => {
        rmvBtn.closest('article').querySelector('#item_count').innerHTML = data['qty'];
        checkoutBtn.classList.toggle('hidden', data['count']);
    } )

    return;
    }
    
}

})

      