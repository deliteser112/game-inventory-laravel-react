/**
 * Represents the core Item data structure as it exists in the database and
 * is returned from the API
 */
export interface Item {
  id: number
  name: string
  type: string
  rarity: string
  quantity: number
}

/**
 * Defines the shape of the data needed to create a new item
 * It's the same as an Item but without the server-generated 'id'
 */
export type CreateItemPayload = Omit<Item, "id">
