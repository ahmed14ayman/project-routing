var outputDiv = document.getElementById('output');
const loginButton = document.getElementById('loginButton');
const getPostsButton = document.getElementById('getPostsButton');
const addPostButton = document.getElementById('addPostButton');

import axios, { Axios } from 'axios';
import {loginForm} from './spa-html.js';
import {post} from './spa-html.js';
import {addPostForm} from './spa-html.js';

function loginUser(){
    outputDiv.innerHTML = 'user is logged in';
}
function showPost(id){
     outputDiv.innerHTML = "showPost " + id;
}
function editPost(id){
    outputDiv.innerHTML = 'editPost';
    
}
function deletePost(id){
    outputDiv.innerHTML = 'deletePost';
    
}
function addPost(){
    outputDiv.innerHTML = 'addPost';
    
}


loginButton.addEventListener('click',function(){
    outputDiv.innerHTML = loginForm 
    document.getElementById('submitLogin').addEventListener('click',function(){
        loginUser()
    });
});

getPostsButton.addEventListener('click',function(){
    outputDiv.innerHTML = '<h1>Posts:</h1>';
    Axios.
    outputDiv.innerHTML += post('post title',10);
})


document.body.addEventListener('click',function(){
    if(event.target.tagName === 'A' && event.target.hasAttribute('data-id')){
        const postId = event.target.getAttribute('data-id');
        if (event.target.id === 'show'){
            showPost(postId);
        }
        else if (event.target.id === 'edit'){
            editPost(postId);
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