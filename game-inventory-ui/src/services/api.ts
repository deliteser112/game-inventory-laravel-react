import type { Item, CreateItemPayload } from "@/types/inventory"

const BASE_URL = import.meta.env.VITE_API_BASE_URL

/**
 * ApiService class to handle all network requests for the inventory
 */
class ApiService {
  private static instance: ApiService
  private readonly baseUrl: string

  private constructor(baseUrl: string) {
    this.baseUrl = baseUrl
  }

  /**
   * Gets the single instance of the ApiService.
   */
  public static getInstance(): ApiService {
    if (!ApiService.instance) {
      ApiService.instance = new ApiService(BASE_URL)
    }
    return ApiService.instance
  }

  /**
   * A private helper to handle API responses, parse JSON, and manage errors
   */
  private async _handleResponse<T>(response: Response): Promise<T> {
    if (!response.ok) {
      const errorText = await response.text()
      console.error("API Error:", errorText)
      throw new Error(`API request failed with status ${response.status}`)
    }
    return response.json() as Promise<T>
  }

  /**
   * Fetches the full list of inventory items
   * @param signal - An optional AbortSignal to cancel the request
   * @returns A promise that resolves to an array of Items
   */
  public async getItems(signal?: AbortSignal): Promise<Item[]> {
    const response = await fetch(`${this.baseUrl}/items`, { signal })
    return this._handleResponse<Item[]>(response)
  }

  /**
   * Adds a new item to the inventory
   * @param payload - The data for the new item
   * @returns A promise that resolves to the newly created Item
   */
  public async addItem(payload: CreateItemPayload): Promise<Item> {
    const response = await fetch(`${this.baseUrl}/items`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    })
    return this._handleResponse<Item>(response)
  }

  /**
   * Updates only the quantity of an existing item
   * @param id - The ID of the item to update
   * @param quantity - The new quantity
   * @returns A promise that resolves to the updated Item
   */
  public async updateItemQuantity(id: number, quantity: number): Promise<Item> {
    const response = await fetch(`${this.baseUrl}/items/${id}/quantity`, {
      method: "PATCH",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ quantity }),
    })
    return this._handleResponse<Item>(response)
  }

  /**
   * Deletes an item from the inventory
   * @param id - The ID of the item to delete
   * @returns A promise that resolves when the deletion is complete
   */
  public async deleteItem(id: number): Promise<void> {
    const response = await fetch(`${this.baseUrl}/items/${id}`, {
      method: "DELETE",
    })
    if (!response.ok) {
      throw new Error(`API request failed with status ${response.status}`)
    }
  }
}

export const apiService = ApiService.getInstance()
