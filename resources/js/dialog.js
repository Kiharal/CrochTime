const dialog = document.getElementById('item-dialog')
if(dialog){
    dialog.showModal()
}

addEventListener('click', (e) => {
    if(dialog.contains(e.target)){
         console.log(1)
         
    }
    else{
        dialog.close()
    }
    })