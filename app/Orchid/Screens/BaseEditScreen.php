<?php

namespace App\Orchid\Screens;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Layouts\Tabs;
use Orchid\Screen\Screen;

abstract class BaseEditScreen extends Screen
{
    /**
     * The model instance being edited
     */
    protected ?Model $modelInstance = null;

    /**
     * Get the resource name (singular)
     */
    abstract protected function getResourceName(): string;

    /**
     * Get the base route name (e.g., 'platform.user')
     */
    abstract protected function getResourceRoute(): string;

    /**
     * Get the Eloquent model class
     */
    abstract protected function getModel(): string;

    /**
     * Get the field to use as title
     */
    abstract protected function getTitleField(): string;

    /**
     * Get the icon for the screen
     */
    abstract protected function getIcon(): string;

    /**
     * Get form fields grouped by tabs
     */
    abstract protected function getFormFields(): iterable;

    /**
     * Get validation rules
     */
    abstract protected function validationRules(): array;

    /**
     * Modify data before save
     */
    protected function beforeSave(array $data): array
    {
        return $data;
    }

    /**
     * Actions after save
     */
    protected function afterSave(Model $model, array $data): void
    {
    }

    public function commandBar(): iterable
    {
        $model = $this->getModelInstance();
        $isEdit = $model && $model->exists;

        return [
            Link::make('Back to List')
                ->route('platform.'.$this->getResourceName().'.list')
                ->icon('arrow-left')
                ->class('btn btn-outline-secondary'),

            Button::make($isEdit ? 'Update' : 'Create')
                ->icon($isEdit ? 'check' : 'plus')
                ->class('btn btn-primary ms-2')
                ->method('save'),
        ];
    }

    public function layout(): iterable
    {
        $fields = $this->getFormFields();

        // Wrap in Tabs if there are multiple cards (tabs)
        if (count($fields) > 1) {
            $tabs = [];
            foreach ($fields as $index => $card) {
                if ($card instanceof Card) {
                    $tabs[$card->getTitle() ?? 'Tab '.($index + 1)] = $card;
                }
            }
            return [new Tabs($tabs)];
        }

        return $fields;
    }

    public function save(): \Illuminate\Http\RedirectResponse
    {
        $data = $this->validateRequest();
        $data = $this->beforeSave($data);

        $modelClass = $this->getModel();
        $resourceName = $this->getResourceName();

        // Extract model data
        $modelData = $data[$resourceName] ?? $data;

        // Get or create model
        if ($this->getModelInstance() && $this->getModelInstance()->exists) {
            $model = $this->getModelInstance();
            $model->fill($modelData);
            $model->save();
        } else {
            $model = $modelClass::create($modelData);
        }

        // Set model instance for afterSave
        $this->modelInstance = $model;

        // After save hook
        $this->afterSave($model, $data);

        // Redirect
        return redirect()->route('platform.'.$resourceName.'.view', $model->getKey())
            ->with('success', $this->getResourceTitle().' '.($model->wasRecentlyCreated ? 'created' : 'updated').' successfully.');
    }

    protected function validateRequest(): array
    {
        return request()->validate($this->validationRules());
    }

    protected function getModelInstance(): ?Model
    {
        return $this->modelInstance;
    }

    protected function getResourceTitle(): string
    {
        return ucfirst(str_replace('_', ' ', $this->getResourceName()));
    }
}
