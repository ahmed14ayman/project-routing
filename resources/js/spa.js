const loginButton = document.getElementById('loginButton');
const getPostsButton = document.getElementById('getPostsButton');
const addPostButton = document.getElementById('addPostButton');
const outputDiv = document.getElementById('output');
import axios from 'axios';
import {loginForm} from './spa-html';
import {post} from './spa-html';
import {addPostForm} from './spa-html';
import {editPostForm} from './spa-html';

function loginUser(){
    const formData = new FormData(document.getElementById('loginForm'));
    console.log(formData)
    axios.post('/login',formData)
        .then(response =>{
            outputDiv.innerHTML = 'user is logged in '
        })
        .catch(error =>{
            console.log(error)
            outputDiv.innerHTML = `<h4>something went wrong ! ${error.message} </h4>`
        })
    
    
}

function showPost(id){
    axios.get('/api/posts/'+id)
        .then(response =>{
                return response.data.data
        })
        .then(post =>{
            outputDiv.innerHTML = `<h2>${post.title}</h2>
            <p>${post.content}</p> `
        })
        .catch(error =>{
            console.log(error)
            outputDiv.innerHTML = 'something went wrong'
        })
}

function editPost(id){
    const formData = new FormData(document.getElementById('editPostForm'))
    formData.append('_method', 'PUT');
    axios.post('/api/posts/'+id,formData)
        .then(response =>{
            getPostsButton.click();
        })
        .catch(error=>{
            console.log(error.response.data)
            outputDiv.innerHTML = `somthing went wrong .`+error.response.data.message
        })
        
    }
    
    
function deletePost(id){
    axios.delete('/api/posts/'+id)
        .then(response=>{
            getPostsButton.click();
        }) 
        .catch(error=>{
            console.log(error.response.data)
            outputDiv.innerHTML = `somthing went wrong .`+error.response.data.message
        })
}

    function addPost(){
    const formData = new FormData(document.getElementById('addPostForm'))
    axios.post('/api/posts',formData)
        .then(response=>{
            
            getPostsButton.click();
        })
        .catch(error=>{
            console.error('Add Post error:',error);
            outputDiv.innerHTML = '<p>Error adding post. Please try again.</p>';
        }) 
    
}
    
        


loginButton.addEventListener('click',function(){
    outputDiv.innerHTML = loginForm ;
    document.getElementById('submitLogin').addEventListener('click',function(){
        loginUser();
    })
});

getPostsButton.addEventListener('click',function(){
    outputDiv.innerHTML = '<h2>Posts . . . </h2>';
    axios.get('/api/posts')
    .then($response =>{
        return $response.data.data
    })
    .then(posts =>{
        posts.forEach(post_item => {
            outputDiv.innerHTML += post(post_item.title,post_item.id)
        });
    })
    .catch($error =>{
        console.log($error)
        outputDiv.innerHTML = '<h4>something went wrong !</h4>'
    })

    
});
document.body.addEventListener('click',function(event){
    if(event.target.tagName === 'A' && event.target.hasAttribute('data-id')){
        const id = event.target.getAttribute('data-id');
        if(event.target.id === 'show'){
            showPost(id);
        }
        else if(event.target.id === 'edit'){
            outputDiv.innerHTML = editPostForm ;
            document.getElementById('submitEdtiButton').addEventListener('click',function(){
                editPost(id)
            })
            
        }
        else if(event.target.id === 'delete'){
            deletePost(id)
        }
    }
    
})

addPostButton.addEventListener('click',function(){
    outputDiv.innerHTML = addPostForm ;
    document.getElementById('submitPostButton').addEventListener('click',function(){
        addPost();
    })
});
