var outputDiv = document.getElementById('output');
const loginButton = document.getElementById('loginButton');
const getPostsButton = document.getElementById('getPostsButton');
const addPostButton = document.getElementById('addPostButton');
import {loginForm} from './spa-html.js'
import {post} from './spa-html.js'
import {addPostForm} from './spa-html.js'
import {editPostForm} from './spa-html.js'
import {back} from './spa-html.js'


function loginUser() {
    const formData = new FormData(document.getElementById('loginForm'));
    // console.log(formData.get('email'));
    axios.post('/login',formData)
        .then(response=>{
            outputDiv.innerHTML = `<p>user logged in </p>`;
        })
        .catch(error =>{
            outputDiv.innerHTML = `<p>Error login. Please try again. ${error.response.data.message}</p>`;
        })
}

function showPost(id){
    axios.get('/api/posts/'+id)
        .then(response=>{
            return response.data.data;
        })
        .then(post =>{
            outputDiv.innerHTML = `<h3>${post.title}</h3>`
            outputDiv.innerHTML += `<p>${post.content}</p>`
            outputDiv.innerHTML += back
        })
        .catch(error=>{
            console.log('Show post error:',error);
            outputDiv.innerHTML = '<p>Error fetching post. Please try again.'
        })
    
}
function editPost(id){
    outputDiv.innerHTML = `<p>edit post ${id} in the db </p>`
}
function deletePost(id){
    outputDiv.innerHTML = `<p>delete content ${id}</p>`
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

loginButton.addEventListener('click', function(){
    axios.get('/sanctum/csrf-cookie').then(response => console.log(response))
    outputDiv.innerHTML = loginForm
    document.getElementById('submitLogin').addEventListener('click', ()=>{ 
        loginUser();
    })      
})

getPostsButton.addEventListener('click',function(){
    axios.get('/api/posts')
        .then(response=>{
            return response.data.data
        })
        .then(posts=>{
            // console.log(posts)
            outputDiv.innerHTML = '<h2>Posts:</h2>';
            posts.forEach(post_item =>{
                outputDiv.innerHTML += post(post_item.title,post_item.id)
            })
        })
        .catch(error =>{
            console.error('Get posts error:',error);
            outputDiv.innerHTML = '<p>Error fetching posts. Please try again. </p>';
        })
    outputDiv.innerHTML = post('titile',10);
});

document.body.addEventListener('click',(event)=>{
    if(event.target.tagName === 'A'&& event.target.hasAttribute('data-id'))
        {
            const postId = event.target.getAttribute('data-id');
            if (event.target.textContent === 'show'){
                showPost(postId);
            }
            else if (event.target.textContent === 'edit'){
                outputDiv.innerHTML = editPostForm(postId);
            }
            else if (event.target.textContent === 'delete'){
                deletePost(postId);
            }
    } else if(event.target.hasAttribute('data-edit-post-button')){
        const postId = event.target.getAttribute('data-edit-post-button');
        editPost(postId)
    }else if (event.target.textContent === 'back'){
        getPostsButton.click();
    }
})

addPostButton.addEventListener('click',function(){
    outputDiv.innerHTML = addPostForm
    document.getElementById('add-post-button').addEventListener('click',()=> {
        addPost();
    })
})

