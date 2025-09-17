import { Toaster } from "@/components/ui/sonner"
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table"
import { Button } from "@/components/ui/button"
import { AddItemDialog } from "@/components/AddItemDialog"
import { UpdateQuantityDialog } from "@/components/UpdateQuantityDialog"
import { Loader2 } from "lucide-react"
import { useInventory } from "./hooks/useInventory"

function App() {
  const {
    items,
    deletingIds,
    createItemAction,
    handleDelete,
    updateQuantityAction,
  } = useInventory()

  return (
    <div className="container mx-auto p-4 md:p-8">
      <header className="flex justify-between items-center mb-6">
        <h1 className="text-3xl font-bold">Game Inventory</h1>
        <AddItemDialog createAction={createItemAction} />
      </header>
      <main className="border rounded-lg shadow-sm">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Name</TableHead>
              <TableHead>Type</TableHead>
              <TableHead>Rarity</TableHead>
              <TableHead>Quantity</TableHead>
              <TableHead className="text-right">Actions</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {items.length > 0 ? (
              items.map((item) => {
                const isDeleting = deletingIds.has(item.id)
                return (
                  <TableRow key={item.id}>
                    <TableCell className="font-medium">{item.name}</TableCell>
                    <TableCell>{item.type}</TableCell>
                    <TableCell>{item.rarity}</TableCell>
                    <TableCell>{item.quantity}</TableCell>
                    <TableCell className="space-x-2 text-right">
                      <UpdateQuantityDialog
                        item={item}
                        updateAction={updateQuantityAction}
                      />
                      <Button
                        variant="destructive"
                        onClick={() => handleDelete(item)}
                        disabled={isDeleting}
                      >
                        {isDeleting ? (
                          <Loader2 className="size-4 animate-spin" />
                        ) : (
                          "Delete"
                        )}
                      </Button>
                    </TableCell>
                  </TableRow>
                )
              })
            ) : (
              <TableRow>
                <TableCell colSpan={5} className="text-center h-24">
                  No items in inventory. Add one to get started!
                </TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </main>
      <Toaster richColors />
    </div>
  )
}

export default App
