function sendEmail(){
 const templateParams = {
     name: document.querySelector("#name").value,
     email: document.querySelector("#email").value,
     subject: document.querySelector("#subject").value,
     message: document.querySelector("#message").value,
};

emailjs
 .send("service_b48n6ko","template_zj0hub6", templateParams);

}

