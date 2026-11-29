<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CustomRequest extends FormRequest
{
    // protected $stopOnFirstFailure = true;
    // protected $redirect = '/dashboard'; // redirects if validation fails
    // protected $redirectRoute = '/dashboard'; // redirects if validation fails


    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
        // dd($this->route('optionalParameter'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           // 'email' => 'email|unique:users'
            // 'email'=> 'email|unique:users,email_address', // change column to query by  (default `email`)
            'title' => 'bail|required|string|max:10', // bail = if fails, do not check rest, if string fails, max will not be checked,
            // 'photo' => 'mimetypes:image/jpeg,image/jpg,image/png,image/gif', // but user can image.txt, therefore:
            // 'photo'=>['required','extensions:jpg,png'],
            // 'photo' => 'required|image|max:1024',
            // 'name' =>[
            //     'required' ,
            //     function(string $attribute, mixed $value, Closure $fail){ // custom validation rule
            //         if($value === 'John'){
            //             // $fail("You cannot pass {$value} as {$attribute}. ");
            //             $fail('validation.custom_rule')->translate([
            //                 'value' => $value,
            //                 // 'attribute' => $attribute
            //             ],'pl');
            //         }
            //     },
            // ],
            // 'name' => ['required','string',new Uppercase], // Uppercase custom validation rule
            // 'author.description' => 'required', // for nested field data form HTPP request, Postman/Insomnia: JSON Body, Accept application/json, Content-Type application/json

            'credit_card_number' => 'required_if:payment_type,cc', 
            'publish_at' => 'nullable|date', // nullable for optional field (nothing or date)
            'start_date' => 'required|date|after:tomorrow',
            // 'v1\.0' => 'required', // escape dot because . means array (for field named v1.0), not working becouse php replaces dot with _ 
            'password' => 'current_password' // current_password:api api - guard
            // Validate that a string is exactly 12 charasters long...
            // 'title' => 'size:12';
            // Validate that a provided integer equals 10...
            // 'seats' => 'integer|size:10';
            // Validate that an array has exactly 5 elements...
            // 'tags' => 'array|size:5';
            // Validate that an uploaded file is exactly 512 kilobytes...
            // 'image' => 'file|size:512';
        ];
    }
}
