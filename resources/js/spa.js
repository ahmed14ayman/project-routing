var outputDiv = document.getElementById('output');
const loginButton = document.getElementById('loginButton');
const getPostsButton = document.getElementById('getPostsButton');
const addPostButton = document.getElementById('addPostButton');

import axios, { Axios } from 'axios';
import {loginForm} from './spa-html.js';
import {post} from './spa-html.js';
import {addPostForm} from './spa-html.js';
import {editPostForm} from './spa-html.js';


function loginUser(){
    const formData = new FormData(document.getElementById('loginForm'));
    axios.post('/login',formData)
    .then(response => {
        outputDiv.innerHTML = `user is logged in`
    })
    .catch(error => {
        console.error('login error:',error);
        outputDiv.innerHTML = `<p>Error login. Please try again.${error.response.data.message} </p>`;
    })
    
}
function showPost(id){
    axios.get('api/posts/'+id)
        .then(response => {
            return response.data.data
        })
        .then(post => {
            outputDiv.innerHTML = `<h3>${post.title}</h3>`;
            outputDiv.innerHTML += `<p>${post.content}</p>`;
        })
         .catch(error => {
            console.error('Get post error:',error);
            outputDiv.innerHTML = '<p>Error fetching post. Please try again.</p>';
        })
     
}
function editPost(id){
    

    
}
function deletePost(id){
    outputDiv.innerHTML = 'deletePost';
    
}
function addPost(){
    const formData = new FormData(document.getElementById('addPostForm'))
    axios.post('/api/posts',formData)
        .then(response=>{
            console.log(response);
            getPostsButton.click();
        })
        .catch(error=>{
            console.error('Add Post error:',error);
            outputDiv.innerHTML = '<p>Error adding post. Please try again.</p>';
        }) 
    
}


loginButton.addEventListener('click',function(){
    outputDiv.innerHTML = loginForm 
    document.getElementById('submitLogin').addEventListener('click',function(){
        loginUser()
    });
});

getPostsButton.addEventListener('click',function(){
    outputDiv.innerHTML = '<h1>Posts:</h1>';
    axios.get('/api/posts')
        .then(response => {
            return response.data.data
        })
        .then(posts =>{
            posts.forEach(post_item => {
                outputDiv.innerHTML += post(post_item.title,post_item.id)
            })
        })
        .catch(error => {
            console.error('Get posts error:',error);
            outputDiv.innerHTML = '<p>Error fetching posts. Please try again.</p>';
        })
    
})


document.body.addEventListener('click',function(){
    if(event.target.tagName === 'A' && event.target.hasAttribute('data-id')){
        const postId = event.target.getAttribute('data-id');
        if (event.target.id === 'show'){
            showPost(postId);
        }
        else if (event.target.id === 'edit'){
            outputDiv.innerHTML = editPostForm ;
            document.getElementById('submitEdtiButton').addEventListener('click',function(){
                editPost(postId)
            })
        }
        else if (event.target.id === 'delete'){
            deletePost(postId);
        }

    }
})

addPostButton.addEventListener('click',function(){
    outputDiv.innerHTML = addPostForm
    const submitPostButton = document.getElementById('submitPostButton').addEventListener('click',function(){
        addPost();
    })
})