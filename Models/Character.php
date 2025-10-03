<?php
namespace App\Models;

class Character extends BaseModel {

    protected $table = 'characters';
    protected $pk = 'id';

    /* Get all characters with basic info */
    public function getAllCharacters() {
        $sql = "SELECT 
                    c.id,
                    c.name,
                    c.species,
                    c.homeworld,
                    c.faction,
                    c.force_sensitive,
                    c.description,
                    c.views_count,
                    c.likes_count,
                    c.created_at,
                    u.username as created_by_username
                FROM characters c
                LEFT JOIN users u ON c.created_by = u.id
                ORDER BY c.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* Get character by ID */
    public function getCharacterById($id) {
        $sql = "SELECT 
                    c.*,
                    u.username as created_by_username
                FROM characters c
                LEFT JOIN users u ON c.created_by = u.id
                WHERE c.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /* Get comments for a character */
    public function getCharacterComments($characterId) {
        $sql = "SELECT 
                    co.id,
                    co.content,
                    co.created_at,
                    u.username
                FROM comments co
                JOIN users u ON co.user_id = u.id
                WHERE co.character_id = :character_id
                ORDER BY co.created_at ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':character_id', $characterId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* Search characters by name */
    public function searchByName($searchTerm) {
        $searchPattern = '%' . $searchTerm . '%';
        
        $sql = "SELECT 
                    c.id,
                    c.name,
                    c.species,
                    c.homeworld,
                    c.faction,
                    c.force_sensitive,
                    c.description,
                    c.views_count,
                    c.likes_count,
                    c.created_at,
                    u.username as created_by_username
                FROM characters c
                LEFT JOIN users u ON c.created_by = u.id
                WHERE c.name LIKE :search_term
                ORDER BY c.name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':search_term', $searchPattern);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}