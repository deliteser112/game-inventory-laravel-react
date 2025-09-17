import { useEffect, useState, useCallback } from "react"
import { apiService } from "@/services/api"
import type { Item } from "@/types/inventory"
import { toast } from "sonner"

export function useInventory() {
  const [items, setItems] = useState<Item[]>([])
  const [deletingIds, setDeletingIds] = useState<Set<number>>(new Set())

  const fetchItems = useCallback(async (signal?: AbortSignal) => {
    try {
      const serverItems = await apiService.getItems(signal)
      setItems(serverItems)
    } catch (error) {
      if ((error as Error).name !== "AbortError") {
        toast.error("Could not fetch inventory from the server.")
        console.error("Error in fetchItems:", error)
      }
    }
  }, [])

  useEffect(() => {
    const controller = new AbortController()
    fetchItems(controller.signal)

    return () => {
      controller.abort()
    }
  }, [fetchItems])

  const createItemAction = async (formData: FormData) => {
    const name = formData.get("name") as string
    const type = formData.get("type") as string
    const rarity = formData.get("rarity") as string
    const quantity = parseInt(formData.get("quantity") as string, 10)

    try {
      await apiService.addItem({ name, type, rarity, quantity })

      await fetchItems()

      toast.success("Item added successfully.")
    } catch (error) {
      toast.error("Failed to add item.")
      console.error("Error in createItemAction:", error)
    }
  }

  const updateQuantityAction = async (formData: FormData) => {
    const id = parseInt(formData.get("id") as string, 10)
    const quantity = parseInt(formData.get("quantity") as string, 10)

    try {
      const updatedItem = await apiService.updateItemQuantity(id, quantity)

      setItems((currentItems) =>
        currentItems.map((item) => (item.id === id ? updatedItem : item))
      )

      toast.success("Quantity updated.")
    } catch (error) {
      toast.error("Failed to update quantity.")
      console.error("Error in updateQuantityAction:", error)
    }
  }

  const handleDelete = async (itemToDelete: Item) => {
    setDeletingIds((prev) => new Set(prev).add(itemToDelete.id))

    try {
      await apiService.deleteItem(itemToDelete.id)
      setItems((currentItems) =>
        currentItems.filter((item) => item.id !== itemToDelete.id)
      )
      toast.success("Item deleted.")
    } catch (error) {
      toast.error("Failed to delete item.")
      console.error("Error in handleDelete:", error)
    } finally {
      setDeletingIds((prev) => {
        const newSet = new Set(prev)
        newSet.delete(itemToDelete.id)
        return newSet
      })
    }
  }

  return {
    items,
    deletingIds,
    createItemAction,
    updateQuantityAction,
    handleDelete,
  }
}
