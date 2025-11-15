

var x = 1;

function m(){
    var a = document.getElementById("a1");
    a.className = "a f"+x;
    x++;
    
    if(x===4){
    x = 1;
    }
}
function m1(){
    var sp1 = document.getElementById("sp1");
    sp1.className = "img";
    
}
function m2(){
    var sp2 = document.getElementById("sp2");
    sp2.className = "img2";
    
}
