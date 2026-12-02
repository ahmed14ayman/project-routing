const loginButton = document.getElementById('loginButton');
const getPostsButton = document.getElementById('getPostsButton');
const addPostButton = document.getElementById('addPostButton');
const outputDev = document.getElementById('output');
import {loginForm} from './spa-html';
import {post} from './spa-html';
import {addPostForm} from './spa-html';
import {editPostForm} from './spa-html';

function loginUser(){
    const formData = new FormData(document.getElementById('loginForm'));
    console.log(formData)
    axios.post('/login',formData)
        .then(response =>{
            outputDev.innerHTML = 'user is logged in '
        })
        .catch(error =>{
            console.log(error)
            outputDev.innerHTML = `<h4>something went wrong ! ${error.message} </h4>`
        })
    
    
}

function showPost(id){
    axios.get('/api/posts/'+id)
        .then(response =>{
                return response.data.data
        })
        .then(post =>{
            outputDev.innerHTML = `<h2>${post.title}</h2>
            <p>${post.content}</p> `
        })
        .catch(error =>{
            console.log(error)
            outputDev.innerHTML = 'something went wrong'
        })
}

function editPost(id){
    outputDev.innerHTML = 'edit '+id;
}
function deletePost(id){
    outputDev.innerHTML = 'delete '+id;
}

function addPost(){
    outputDev.innerHTML = 'new post add'
}

loginButton.addEventListener('click',function(){
    outputDev.innerHTML = loginForm ;
    document.getElementById('submitLogin').addEventListener('click',function(){
        loginUser();
    })
});

getPostsButton.addEventListener('click',function(){
    outputDev.innerHTML = '<h2>Posts . . . </h2>';
    axios.get('/api/posts')
    .then($response =>{
        return $response.data.data
    })
    .then(posts =>{
        posts.forEach(post_item => {
            outputDev.innerHTML += post(post_item.title,post_item.id)
        });
    })
    .catch($error =>{
        console.log($error)
        outputDev.innerHTML = '<h4>something went wrong !</h4>'
    })

    
});
document.body.addEventListener('click',function(event){
    if(event.target.tagName === 'A' && event.target.hasAttribute('data-id')){
        const id = event.target.getAttribute('data-id');
        if(event.target.id === 'show'){
            showPost(id);
        }
        else if(event.target.id === 'edit'){
            outputDev.innerHTML = editPostForm(id) ;
            document.getElementById('')
            
        }
        else if(event.target.id === 'delete'){
            deletePost(id)
        }
    }
    
})

addPostButton.addEventListener('click',function(){
    outputDev.innerHTML = addPostForm ;
    document.getElementById('add-post-button').addEventListener('click',function(){
        addPost();
    })
});
