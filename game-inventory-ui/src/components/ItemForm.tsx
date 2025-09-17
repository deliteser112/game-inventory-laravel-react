import { useFormStatus } from "react-dom"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import type { Item } from "@/types/inventory"
import { DialogFooter } from "./ui/dialog"

function SubmitButton({ children }: { children: React.ReactNode }) {
  const { pending } = useFormStatus()
  return (
    <Button type="submit" disabled={pending}>
      {pending ? "Saving..." : children}
    </Button>
  )
}

interface ItemFormProps {
  action: (formData: FormData) => void
  initialData?: Item
  buttonText: string
  formRef?: React.RefObject<HTMLFormElement | null>
}

export const ItemForm = ({
  action,
  initialData,
  buttonText,
  formRef,
}: ItemFormProps) => {
  return (
    <form ref={formRef} action={action}>
      {initialData?.id && (
        <input type="hidden" name="id" value={initialData.id} />
      )}

      <div className="grid gap-4 py-4">
        <div className="grid grid-cols-4 items-center gap-4">
          <Label htmlFor="name" className="text-right">
            Name
          </Label>
          <Input
            id="name"
            name="name"
            className="col-span-3"
            defaultValue={initialData?.name ?? ""}
            required
          />
        </div>
        <div className="grid grid-cols-4 items-center gap-4">
          <Label htmlFor="type" className="text-right">
            Type
          </Label>
          <Input
            id="type"
            name="type"
            className="col-span-3"
            defaultValue={initialData?.type ?? ""}
            required
          />
        </div>
        <div className="grid grid-cols-4 items-center gap-4">
          <Label htmlFor="rarity" className="text-right">
            Rarity
          </Label>
          <Input
            id="rarity"
            name="rarity"
            className="col-span-3"
            defaultValue={initialData?.rarity ?? ""}
            required
          />
        </div>
        <div className="grid grid-cols-4 items-center gap-4">
          <Label htmlFor="quantity" className="text-right">
            Quantity
          </Label>
          <Input
            id="quantity"
            name="quantity"
            type="number"
            className="col-span-3"
            defaultValue={initialData?.quantity ?? 1}
            min="1"
            required
          />
        </div>
      </div>
      <DialogFooter>
        <SubmitButton>{buttonText}</SubmitButton>
      </DialogFooter>
    </form>
  )
}
