export const loginForm = `
    <form id="loginForm">

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>

        <button id="submitLogin" type="button">Submit</button>
    </form>
`



export const post = (post_title,post_id)=> `
     <p>${post_title}
        <a data-id="${post_id}" id="show" style="cursor: pointer; color: blue; ">show</a>
        <a data-id="${post_id}" id="edit" style="cursor: pointer; color: green; ">edit</a>
        <a data-id="${post_id}" id="delete" style="cursor: pointer; color: red; ">delete</a>
    </p> 
    `

export const addPostForm = `
    <form id="addPostForm">
        <label for="title">Title</label>
        <input type="text" name="title" id="title">
        <label for="content">Content</label>
        <textarea id="content" name="content"></textarea>

        <button type="button" id="submitPostButton" >Submit</button>
    </form>
`

export const editPostForm = `
    <form id="editPostForm">
        <label for="title">Title</label>
        <input type="text" name="title" id="title">
        <label for="content">Content</label>
        <input type="text" name="content" id="content">

        <button id="submitEdtiButton" type="button">Submit</button>
    </form>
`
export const back = ` <a id="backButton" style="cursor: pointer;color: red;">back</a>

`