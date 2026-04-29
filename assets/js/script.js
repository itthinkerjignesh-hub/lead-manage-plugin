jQuery(document).ready(function($){

   $('#leadForm').on('submit', function(e){
       e.preventDefault();

       let formData = {
           action: 'save_lead',
           name: $('input[name="name"]').val(),
           phone: $('input[name="phone"]').val()
       };

       $.post(lead_ajax.ajax_url, formData, function(response){
            let res = JSON.parse(response);
            $('#response').html(res.message);
            $('#leadForm')[0].reset();
            let newLead = `
                <p>
                    <strong>${res.name}</strong> - ${res.phone}
                </p>
            `;
            $('#leadList').append(newLead);
       });
   });
});
