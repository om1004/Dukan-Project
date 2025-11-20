import axios from "axios";

document.addEventListener("DOMContentLoaded", function () {
    axios.get('/getSuppliers')
        .then(function (res) {
            const result = res.data;
            if(result.status == 'success'){
                const suppliers = result.suppliers;
                console.log(suppliers);
               const suppSelect =  document.querySelector("#supp-name");
                suppliers.forEach(function(supplier){
                    let option = document.createElement('option');
                    option.innerHTML = `
                    ${supplier.name+' '+supplier.gstin}
                    
                    `;
                option.setAttribute('value',`${supplier.name+' '+supplier.gstin}`);
                suppSelect.appendChild(option);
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


const form = document.getElementById('billForm');

const makeRequest = (supplier,date,billno,item,amt5,amt12,amt18,amt28)=>{
        axios.post('/saveBill', {
            supplier : supplier,
            date : date,
            billno : billno,
            item : item,
            amt5 : amt5,
            amt12 : amt12,
            amt18 : amt18,
            amt28 : amt28
        })
            .then(function (res) {
                console.log(res);
                const result = res.data;
                if(result.status){
                    console.log(result.status);
                    if(result.data.status_flag){
                        alert(result.data.presence);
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
    const supplier = document.getElementById('supp-name').value;
    // const sgstin = document.getElementById('supp-gstin').value;
    const date = document.getElementById('date').value;
    const billno = document.getElementById('billno').value;
    const item = document.getElementById('item').value;
    const amt5 = document.getElementById('amt5').value;
    const amt12 = document.getElementById('amt12').value;
    const amt18 = document.getElementById('amt18').value;
    const amt28 = document.getElementById('amt28').value;

    if(item != "" || billno != "")
    makeRequest(supplier,date,billno,item,amt5,amt12,amt18,amt28);
    else
    alert("some field is not filled correctly");
});