const submitButton = document.querySelector('#submit')
const form = document.querySelector('.form-main')
const checkbox = document.querySelector('#agree') 
const error = document.querySelector('.error')  

form.addEventListener('submit', async (e)=>{
    e.preventDefault()


    const formData = await fetch('../php-validation/validate.php', {
        method: 'POST',
        body: new FormData(form,submitButton)
    })

    console.log(formData)
    
    if (formData.redirected){
        window.location.href = formData.url
    } else{
        const response = await formData.text()
        alert(response)
    }
})