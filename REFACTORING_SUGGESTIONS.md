# ModuleDescriptorDisplayClass.php - Refactoring Suggestions

## Critical Issues

### 1. **Class Size and Separation of Concerns**
**Problem**: Single class (~2000+ lines) handling multiple responsibilities
- Display logic mixed with business logic
- Data retrieval mixed with presentation
- Both admin and viewer functionality in same class

**Solution**:
```php
// Split into separate classes:
- ModuleDescriptor (data model)
- ModuleDescriptorService (business logic)
- ModuleDescriptorPresenter (view logic)
- ModuleAdminPresenter extends ModuleDescriptorPresenter
- ModuleViewerPresenter extends ModuleDescriptorPresenter
```

### 2. **JavaScript Generation in PHP**
**Problem**: Large blocks of JavaScript embedded in PHP strings
- Difficult to maintain and debug
- No syntax highlighting
- XSS vulnerabilities possible

**Solution**:
```php
// Move to separate .js files
- assets/js/module-admin.js
- assets/js/module-viewer.js
- Use data attributes to pass PHP data to JavaScript
```

### 3. **Massive processActions() Method**
**Problem**: Method is 600+ lines with deeply nested conditionals
- Hard to understand and test
- Multiple responsibilities
- Code duplication

**Solution**: Use Command Pattern
```php
interface ActionCommand {
    public function execute(array $data): void;
}

class ConfirmModuleAction implements ActionCommand { ... }
class UpdateModuleAction implements ActionCommand { ... }
class AddModuleAction implements ActionCommand { ... }
```

### 4. **SQL Query Building**
**Problem**: Direct array passing to database methods
- No query abstraction
- Potential for bugs

**Solution**: Use Query Builder or ORM
```php
// Instead of:
$this->ModuleDescriptorData->updateTable("tableMD", "id", $columns, $values);

// Use:
$this->moduleRepository->update($module)->set($fields)->where('id', $id)->execute();
```

## Major Issues

### 5. **Repeated HTML Generation Patterns**
**Problem**: Similar form input patterns repeated 100+ times

**Solution**: Create form builder helpers
```php
class FormBuilder {
    public function textInput($name, $label, $value, $disabled = false) { ... }
    public function select($name, $label, $options, $selected, $disabled = false) { ... }
    public function checkbox($name, $label, $value, $checked = false) { ... }
    public function textarea($name, $label, $value, $disabled = false, $rows = 4) { ... }
}

// Usage:
$form = new FormBuilder();
$str .= $form->textInput('Title', 'Title:', $module->moduletitle, !$adminPermission);
```

### 6. **Magic Array Keys**
**Problem**: Hard-coded array keys scattered throughout
```php
// Current:
$values['id'] = $data['moduleID'];
$values['confirmed'] = ($action=='confirm'?1:NULL);

// Better: Use constants or objects
class ModuleFields {
    const ID = 'id';
    const CONFIRMED = 'confirmed';
    const MODULE_ID = 'moduleID';
}
```

### 7. **Deep Nesting and Complexity**
**Problem**: Methods with 4-5 levels of nesting

**Solution**: Extract to smaller methods
```php
private function processExamData(array $element, array $data): void {
    foreach ($data['Exam'] as $exam) {
        if ($exam['Delete']) {
            $this->deleteExam($exam);
        } else {
            $this->saveExam($exam, $element);
        }
    }
}

private function deleteExam(array $exam): void { ... }
private function saveExam(array $exam, array $element): void { ... }
```

### 8. **Hard-coded Values and Configuration**
**Problem**: Hard-coded strings, arrays, and configurations throughout

**Solution**: Move to configuration class
```php
class ModuleDescriptorConfig {
    public const TEACHING_METHODS = ['Lecture', 'Seminar', 'Lab', 'Workshop'];
    public const ASSESSMENT_TYPES = ['Exam', 'Coursework', 'Practical'];
    public const TERMS = ['Autumn', 'Spring', 'Summer'];
    public const GRADING_METHODS = ['Numeric', 'Pass/Fail'];
}
```

### 9. **Inconsistent Data Handling**
**Problem**: Different methods for handling similar data

```php
// Example: Processing lists with different patterns
// In processActions:
$values['codes'] = implode(',', $data[$field]);

// In pageElements:
$values["moduleID"] = implode(",", array_filter(array_unique($moduleids)));

// Solution: Create utility class
class DataProcessor {
    public function joinArray(array $data, string $separator = ','): string { ... }
    public function splitArray(string $data, string $separator = ','): array { ... }
}
```

## Medium Issues

### 10. **No Input Validation**
**Problem**: User input used directly without validation

**Solution**: Add validation layer
```php
class ModuleValidator {
    public function validateModule(array $data): ValidationResult {
        $errors = [];
        if (empty($data['Title'])) $errors[] = 'Title is required';
        if ($data['ECTS'] && !is_numeric($data['ECTS'])) $errors[] = 'ECTS must be numeric';
        return new ValidationResult($errors);
    }
}
```

### 11. **No Error Handling**
**Problem**: No try-catch blocks, errors displayed inline

**Solution**: Implement proper error handling
```php
try {
    $this->service->updateModule($data);
    // Redirect or show success
} catch (ValidationException $e) {
    $this->presenter->showValidationErrors($e->getErrors());
} catch (RepositoryException $e) {
    $this->presenter->showErrorMessage('Database error occurred');
    $logger->error($e->getMessage());
}
```

### 12. **Global Data Access**
**Problem**: Session accessed globally

**Solution**: Inject dependencies
```php
class ModuleDescriptorDisplay {
    private Session $session;
    private ModuleRepository $repository;
    private Logger $logger;
    
    public function __construct(Session $session, ModuleRepository $repository, Logger $logger) {
        $this->session = $session;
        $this->repository = $repository;
        $this->logger = $logger;
    }
}
```

### 13. **CSS and JavaScript Bloat in PHP**
**Problem**: Large style and script blocks in PHP methods

**Solution**: Create separate files and link them
```php
// Instead of inline styles in displayHTMLHeader():
echo '<link rel="stylesheet" href="/assets/css/module-descriptor.css">';

// Instead of inline scripts:
echo '<script src="/assets/js/module-descriptor.js"></script>';
```

### 14. **Duplicate Query Patterns**
**Problem**: Similar database queries repeated

```php
// Current pattern repeated many times:
$data = $this->ModuleDescriptorData->getModuleElements($id);
if ($data) {
    foreach ($data as $item) { ... }
}

// Solution: Create query helper
private function processCollection(array $items, callable $processor): void {
    foreach (array_filter($items) as $item) {
        $processor($item);
    }
}
```

## Refactoring Roadmap

### Phase 1: Foundation (Week 1)
1. Create dependency injection container
2. Extract configuration to config class
3. Create base presenter class
4. Add logger

### Phase 2: Data Layer (Week 2)
1. Create repository pattern
2. Create data transfer objects (DTOs)
3. Add validation layer

### Phase 3: Presentation Layer (Week 3)
1. Create form builder
2. Extract JavaScript to separate files
3. Create presenter classes
4. Move CSS to stylesheets

### Phase 4: Business Logic (Week 4)
1. Create service classes
2. Implement command pattern for actions
3. Add proper error handling
4. Create unit tests

## Example Refactored Structure

```
src/
├── Config/
│   ├── ModuleDescriptorConfig.php
│   └── DatabaseConfig.php
├── Domain/
│   ├── Module.php
│   ├── ModuleElement.php
│   └── ModuleCode.php
├── Application/
│   ├── Services/
│   │   ├── ModuleService.php
│   │   └── ModuleElementService.php
│   └── Commands/
│       ├── UpdateModuleCommand.php
│       ├── AddModuleCommand.php
│       └── ConfirmModuleCommand.php
├── Infrastructure/
│   ├── Repositories/
│   │   └── ModuleRepository.php
│   └── Persistence/
│       └── ModuleDescriptorDataAdapter.php
└── Presentation/
    ├── Presenters/
    │   ├── ModuleDescriptorPresenter.php
    │   ├── ModuleAdminPresenter.php
    │   └── ModuleViewerPresenter.php
    ├── FormBuilders/
    │   └── ModuleFormBuilder.php
    └── ViewModels/
        ├── ModuleViewModel.php
        └── ModuleListViewModel.php
```

## Quick Wins (Can do immediately)

1. Extract `displayBanner()` and `displayHTMLHeader()` output to template files
2. Move all form inputs to FormBuilder
3. Extract color constants to Config class
4. Create array constants for repeated option lists
5. Split `processActions()` into action handler classes
6. Extract JavaScript to separate files
7. Add input validation before processing
8. Add try-catch error handling to main methods

---

## Priority Summary

| Priority | Issue | Impact | Effort |
|----------|-------|--------|--------|
| 🔴 Critical | Monolithic class design | Very High | High |
| 🔴 Critical | 600-line processActions() | Very High | High |
| 🔴 Critical | Embedded JavaScript | High | Medium |
| 🟠 High | No input validation | High | Medium |
| 🟠 High | Repeated form patterns | Medium | Low |
| 🟠 High | No error handling | High | Medium |
| 🟡 Medium | Hard-coded config | Medium | Low |
| 🟡 Medium | Deep nesting | Medium | Medium |
| 🟡 Medium | Global dependencies | Medium | Low |

---

## Estimated Effort

- **Phase 1-4 Total**: 4 weeks
- **Quick Wins Only**: 3-5 days
- **Critical Issues Only**: 2 weeks

Start with Quick Wins to see immediate improvements, then proceed with Phase 1-4 for complete refactoring.
