var outputDiv = document.getElementById('output');
const loginButton = document.getElementById('loginButton');
const getPostsButton = document.getElementById('getPostsButton');
const addPostButton = document.getElementById('addPostButton');

import axios from 'axios';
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
    .catch(error =>{
        outputDiv.innerHTML = `<p>Error login. Please try again. ${error.response.data.message} </p>`;
    })
    
}
function showPost(id){
    axios.get('/api/posts/'+id)
        .then(response => {
            return response.data.data
        })
        .then(post => {
            outputDiv.innerHTML = `<h2>${post.title}</h2>`;
            outputDiv.innerHTML += `<p>${post.content}</p>`;
        })
         .catch(error => {
            console.error('Show post error:',error);
            outputDiv.innerHTML = '<p>Error fetching post. Please try again.</p>';
        })
     
}
function editPost(id){
    const updatedPostData = new FormData(document.getElementById('editPostForm'));
    updatedPostData.append('_method','PUT');
    axios.post('/api/posts/'+id,updatedPostData)
        .then(updatedPostData => {
            getPostsButton.click();
        })
        .catch(error => {
        console.error('Update post error:', error);

        if (error.response) {
            outputDiv.innerHTML = `
                <p>${error.response.data.error || 'Something went wrong.'}</p>
            `;
        } else {
            outputDiv.innerHTML = '<p>Network error. Please try again.</p>';
        } });

    

    
}
function deletePost(id){
    axios.delete('/api/posts/'+id)
        .then(response => {
            getPostsButton.click();
        }) 
        .catch(error => {
        console.error('delete post error:', error);

        if (error.response) {
            outputDiv.innerHTML = `
                <p>${error.response.data.error || 'Error deleting post. Please try again.'}</p>
            `;
        } else {
            outputDiv.innerHTML = '<p>Network error. Please try again.</p>';
        } });
    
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
    axios.get('/sanctum/csrf-cookie').then(response => console.log(response));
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


document.body.addEventListener('click',function(event){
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
    document.getElementById('submitPostButton').addEventListener('click',function(){
        addPost();
    })
})