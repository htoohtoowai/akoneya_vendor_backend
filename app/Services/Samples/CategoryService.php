<?php
namespace App\Services\Samples;
use App\Repositories\Samples\CategoryRepository;
use App\Exceptions\NotFoundException;
use App\Repositories\ResponseRepository;

class CategoryService
{
    public function __construct(CategoryRepository $categoryRepository, ResponseRepository $responseRepo)
    {
        $this->categoryRepository = $categoryRepository;
        $this->responseRepo = $responseRepo;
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
        $category = $this->categoryRepository->getById($id);

        if (!$category) {
            throw new NotFoundException($this->responseRepo->notFoundMsg);
        }
        return $this->categoryRepository->update($data,$id);
    }
    public function destroy($id)
    {
        $category = $this->categoryRepository->getById($id);
        if (!$category) {
            throw new NotFoundException($this->responseRepo->notFoundMsg);
        }
        return $this->categoryRepository->delete($id);
    }
}
