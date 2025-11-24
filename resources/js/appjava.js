import axios from "axios";

const form = document.getElementById('supplierForm');

const isValid = (sname, sgstin)=>{

    const nameRegex = /^[A-Za-z]+(?: [A-Za-z]+)*$/;
    const gstRegex = /^[A-Za-z0-9]{15}$/;
    if(nameRegex.test(sname) && gstRegex.test(sgstin)){
        return true;
    }
    else{
        alert("invalid name or gstnumber");
        return false;
    }
};

const makeRequest = (sname, sgstin)=>{
        axios.post('/saveSupplier', {
            firstName: sname,
            lastName: sgstin
            })
            .then(function (res) {
                const result = res.data;
                if(result.status){
                    console.log(result.status);
                    if(result.data.status_flag){
                        alert(result.data.presence);
                        window.reload;
                    }
                }
                else{
                    alert("Some problem is there");
                }
                // console.log(res.data);
            })
            .catch(function (error) {
                console.log(error);
            });
        }

form.addEventListener('submit', function(e){
    e.preventDefault();
    const sname = document.getElementById('supp-name').value;
    const sgstin = document.getElementById('supp-gstin').value;
    let upper_sgstin = sgstin.toUpperCase();
    if(isValid(sname,sgstin)){
        makeRequest(sname, upper_sgstin);
    }
    else{
        window.location.reload();
    }
});



// print suppliers list
document.addEventListener("DOMContentLoaded", function () {
    axios.get('/getSuppliers')
        .then(function (res) {
            const result = res.data;
            if(result.status == 'success'){
                const suppliers = result.suppliers;
                console.log(suppliers);
               const tableBody =  document.querySelector("#suppliers tbody");
                suppliers.forEach(function(supplier){
                    let row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${supplier.id}</td>
                    <td>${supplier.name}</td>
                    <td>${supplier.gstin}</td>
                    `;
                row.setAttribute('id',`${supplier.gstin}`);
                tableBody.appendChild(row);
                })
            }
            else{
                alert("something went wrong when fetching supplier data");
            }
        })
        .catch(function (error) {
            console.log(error);
        });
});

