<?php
namespace App\Services\Samples;
use App\Repositories\Samples\CategoryRepository;
use App\Exceptions\NotFoundException;
use App\Http\Utilities\HttpResponseUtility;

class CategoryService
{
    public function __construct(CategoryRepository $categoryRepository, HttpResponseUtility $httpResponseUtility)
    {
        $this->categoryRepository = $categoryRepository;
        $this->httpResponseUtility = $httpResponseUtility;
    }
    public function getAllWithPagination($nextId)
    {
        return $this->categoryRepository->getPaginatedByNextId($nextId);
    }
    public function create($data)
    {
        return $this->categoryRepository->create($data);
    }
    public function update($data,$id)
    {
        $this->notFoundCategoryException($id);
        return $this->categoryRepository->update($data,$id);
    }
    public function destroy($id)
    {
        $this->notFoundCategoryException($id);
        return $this->categoryRepository->delete($id);
    }

    public function notFoundCategoryException($id)
    {
        $category = $this->categoryRepository->getById($id);

        if (!$category) {
            throw new NotFoundException();
        }
    }
}
