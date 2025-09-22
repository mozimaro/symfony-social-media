<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;

class CreatePostSchema
{
    #[Assert\NotBlank(message: "Title is required.")]
    #[Assert\Type("string", message: "Title must be a string.")]
    public ?string $title = null;

    #[Assert\NotBlank(message: "Image is required.")]
    #[Assert\Image(
        maxSize: "5M",
        mimeTypes: ["image/jpeg", "image/png", "image/jpg", "image/webp"],
        mimeTypesMessage: "Please upload a valid image (JPEG, PNG, JPG, WEBP)."
    )]
    public ?\Symfony\Component\HttpFoundation\File\UploadedFile $image = null;

    #[Assert\NotBlank(message: "Description is required.")]
    #[Assert\Type("string", message: "Description must be a string.")]
    public ?string $description = null;
}
