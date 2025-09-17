import { useState, useRef } from "react"
import { Button } from "@/components/ui/button"
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog"
import { ItemForm } from "./ItemForm"

interface AddItemDialogProps {
  createAction: (formData: FormData) => Promise<void>
}

export function AddItemDialog({ createAction }: AddItemDialogProps) {
  const [isOpen, setIsOpen] = useState(false)
  const formRef = useRef<HTMLFormElement>(null)

  const actionWrapper = (formData: FormData) => {
    createAction(formData)
    formRef.current?.reset()
    setIsOpen(false)
  }

  return (
    <Dialog open={isOpen} onOpenChange={setIsOpen}>
      <DialogTrigger asChild>
        <Button onClick={() => setIsOpen(true)}>Add New Item</Button>
      </DialogTrigger>
      <DialogContent className="sm:max-w-[425px]">
        <DialogHeader>
          <DialogTitle>Add New Item</DialogTitle>
          <DialogDescription>
            Fill in the details for the new item.
          </DialogDescription>
        </DialogHeader>
        <ItemForm
          formRef={formRef}
          action={actionWrapper}
          buttonText="Create Item"
        />
      </DialogContent>
    </Dialog>
  )
}
