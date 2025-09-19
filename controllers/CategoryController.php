<?php
require_once __DIR__ . '/../models/Category.php';

class CategoryController {
    private $category_model;

    public function __construct() {
        $this->category_model = new Category();
    }

    public function createCategory($data) {
        // Validate required fields
        if (empty($data['name']) || empty($data['user_id'])) {
            return ['success' => false, 'message' => 'Nome da categoria é obrigatório.'];
        }

        // Check if category already exists for user
        if ($this->category_model->categoryExists($data['name'], $data['user_id'])) {
            return ['success' => false, 'message' => 'Categoria já existe.'];
        }

        $category_id = $this->category_model->createCategory($data);
        
        if ($category_id) {
            return ['success' => true, 'message' => 'Categoria criada com sucesso!', 'id' => $category_id];
        }
        
        return ['success' => false, 'message' => 'Erro ao criar categoria.'];
    }

    public function getCategories($user_id) {
        return $this->category_model->getCategories($user_id);
    }

    public function updateCategory($id, $data, $user_id) {
        // Verify ownership
        $category = $this->category_model->getCategoryById($id, $user_id);
        if (!$category) {
            return ['success' => false, 'message' => 'Categoria não encontrada.'];
        }

        $success = $this->category_model->updateCategory($id, $data);
        
        if ($success) {
            return ['success' => true, 'message' => 'Categoria atualizada com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao atualizar categoria.'];
    }

    public function deleteCategory($id, $user_id) {
        // Verify ownership
        $category = $this->category_model->getCategoryById($id, $user_id);
        if (!$category) {
            return ['success' => false, 'message' => 'Categoria não encontrada.'];
        }

        // Check if category is being used
        if ($this->category_model->categoryInUse($id)) {
            return ['success' => false, 'message' => 'Não é possível excluir categoria em uso.'];
        }

        $success = $this->category_model->deleteCategory($id);
        
        if ($success) {
            return ['success' => true, 'message' => 'Categoria excluída com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao excluir categoria.'];
    }
}
?>
