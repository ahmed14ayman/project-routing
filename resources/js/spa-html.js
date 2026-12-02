export const loginForm = `
    <form id="loginForm">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <button id="submitLogin" type="button">Submit</button>
    </form>
`

export const post = (post_title,post_id) => `
    <p>
        ${post_title}
        <a data-id="${post_id}" id="show" style="cursor:pointer;color:blue">show</a>
        <a data-id="${post_id}" id="edit" style="cursor:pointer;color:green;">edit</a> 
        <a data-id="${post_id}" id="delete" style="cursor: pointer;color: red;">delete</a>
    </p>
`

export const addPostForm =  `
    <form id="addPostForm">
        <label for="name">Title</label>
        <input type="text" name="title" id="name" required>
        <label for="email">Content</label>
        <input type="text" name="content" id="email" required>
        <button id="add-post-button" type="button">Submit</button>
    </form>

`

export const editPostForm = (post_id)=> `
    <form id="editPostFormId">
        <label for="name">Title:</label>
        <input type="text" id="name" name="title" required>
        <label for="email">Content</label>
        <input type="text" name="content" id="email" required>
        <button data-edit-post-button="${post_id}" type="button">Submit</button>
    </form> 
    
`

export const back = ` <a id="backButton" style="cursor: pointer;color: red;">back</a>

`